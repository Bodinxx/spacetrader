<?php
declare(strict_types=1);

header('Content-Type: application/json');

const DATA_DIR = __DIR__ . '/data';
const SAVE_FILE = DATA_DIR . '/savegame.json';

function readJson(string $file): array {
    if (!file_exists($file)) {
        return [];
    }

    $decoded = json_decode((string) file_get_contents($file), true);
    return is_array($decoded) ? $decoded : [];
}

function writeJson(string $file, array $data): void {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

function getRequestData(): array {
    $raw = file_get_contents('php://input');
    $decoded = json_decode((string) $raw, true);
    return is_array($decoded) ? $decoded : [];
}

function clampInt(int $value, int $min, int $max): int {
    return max($min, min($max, $value));
}

function marketForPlanet(array $planet, array $goods): array {
    $market = [];

    foreach ($goods as $good) {
        $tech = (int) $planet['tech'];
        $basePrice = (float) $good['basePrice'];
        $volatility = (float) $good['volatility'];
        $produceBias = 1 + (($tech - (int) $good['minTechProduce']) * -0.06);
        $useBias = 1 + (((int) $good['minTechUse'] - $tech) * 0.05);
        $noise = mt_rand(-100, 100) / 100;

        $price = $basePrice * max(0.5, $produceBias) * max(0.55, $useBias) * (1 + ($noise * $volatility));
        $market[$good['id']] = clampInt((int) round($price), 4, 9999);
    }

    return $market;
}

function distance(array $from, array $to): int {
    $dx = abs((int) $from['x'] - (int) $to['x']);
    $dy = abs((int) $from['y'] - (int) $to['y']);
    return (int) ceil(sqrt(($dx * $dx) + ($dy * $dy)));
}

function cargoUnits(array $cargo): int {
    return array_sum(array_map('intval', $cargo));
}

function normalizeState(array $state): array {
    $state['cargo'] = is_array($state['cargo'] ?? null) ? $state['cargo'] : [];
    $state['turn'] = (int) ($state['turn'] ?? 1);
    $state['cash'] = (int) ($state['cash'] ?? 0);
    $state['fuel'] = (int) ($state['fuel'] ?? 0);
    $state['maxFuel'] = (int) ($state['maxFuel'] ?? 12);
    $state['fuelPrice'] = (int) ($state['fuelPrice'] ?? 8);
    $state['cargoCapacity'] = (int) ($state['cargoCapacity'] ?? 20);
    $state['location'] = (string) ($state['location'] ?? 'terra');

    return $state;
}

function response(array $payload, int $statusCode = 200): void {
    http_response_code($statusCode);
    echo json_encode($payload);
    exit;
}

$planets = readJson(DATA_DIR . '/planets.json');
$goods = readJson(DATA_DIR . '/goods.json');
$defaultState = normalizeState(readJson(DATA_DIR . '/default_state.json'));
$rawState = readJson(SAVE_FILE);
$state = empty($rawState) ? $defaultState : normalizeState($rawState);

$planetsById = [];
foreach ($planets as $planet) {
    $planetsById[$planet['id']] = $planet;
}

$goodsById = [];
foreach ($goods as $good) {
    $goodsById[$good['id']] = $good;
}

$action = $_GET['action'] ?? 'status';
$data = getRequestData();

if ($action === 'reset') {
    $state = $defaultState;
    writeJson(SAVE_FILE, $state);
}

if (!isset($planetsById[$state['location']])) {
    $state['location'] = $defaultState['location'];
}

$currentPlanet = $planetsById[$state['location']];
$market = marketForPlanet($currentPlanet, $goods);

if ($action === 'buy') {
    $goodId = (string) ($data['goodId'] ?? '');
    $qty = max(1, (int) ($data['quantity'] ?? 1));

    if (!isset($goodsById[$goodId])) {
        response(['error' => 'Unknown good.'], 400);
    }

    $unitPrice = $market[$goodId];
    $cost = $unitPrice * $qty;
    $remainingCapacity = $state['cargoCapacity'] - cargoUnits($state['cargo']);

    if ($remainingCapacity < $qty) {
        response(['error' => 'Not enough cargo space.'], 400);
    }

    if ($state['cash'] < $cost) {
        response(['error' => 'Not enough cash.'], 400);
    }

    $state['cash'] -= $cost;
    $state['cargo'][$goodId] = (int) ($state['cargo'][$goodId] ?? 0) + $qty;
}

if ($action === 'sell') {
    $goodId = (string) ($data['goodId'] ?? '');
    $qty = max(1, (int) ($data['quantity'] ?? 1));

    if (!isset($goodsById[$goodId])) {
        response(['error' => 'Unknown good.'], 400);
    }

    $owned = (int) ($state['cargo'][$goodId] ?? 0);
    if ($owned < $qty) {
        response(['error' => 'Not enough cargo to sell.'], 400);
    }

    $unitPrice = $market[$goodId];
    $state['cargo'][$goodId] = $owned - $qty;
    if ($state['cargo'][$goodId] <= 0) {
        unset($state['cargo'][$goodId]);
    }
    $state['cash'] += $unitPrice * $qty;
}

if ($action === 'travel') {
    $destination = (string) ($data['destination'] ?? '');

    if (!isset($planetsById[$destination])) {
        response(['error' => 'Unknown destination.'], 400);
    }

    if ($destination === $state['location']) {
        response(['error' => 'You are already there.'], 400);
    }

    $target = $planetsById[$destination];
    $requiredFuel = distance($currentPlanet, $target);

    if ($state['fuel'] < $requiredFuel) {
        response(['error' => 'Insufficient fuel for that jump.'], 400);
    }

    $state['fuel'] -= $requiredFuel;
    $state['turn'] += 1;
    $state['location'] = $destination;

    if (mt_rand(1, 100) <= 20) {
        $eventLoss = min(180, (int) floor($state['cash'] * 0.08));
        $state['cash'] -= $eventLoss;
        $state['lastEvent'] = "Pirate toll paid: {$eventLoss} credits.";
    } else {
        $state['lastEvent'] = 'Quiet jump. No incidents.';
    }

    $currentPlanet = $target;
    $market = marketForPlanet($currentPlanet, $goods);
}

if ($action === 'refuel') {
    $amount = max(1, (int) ($data['amount'] ?? 1));
    $space = $state['maxFuel'] - $state['fuel'];

    if ($space <= 0) {
        response(['error' => 'Fuel tank already full.'], 400);
    }

    $amount = min($amount, $space);
    $cost = $amount * $state['fuelPrice'];

    if ($state['cash'] < $cost) {
        response(['error' => 'Not enough cash to refuel.'], 400);
    }

    $state['cash'] -= $cost;
    $state['fuel'] += $amount;
}

writeJson(SAVE_FILE, $state);

response([
    'state' => $state,
    'currentPlanet' => $currentPlanet,
    'planets' => $planets,
    'goods' => $goods,
    'market' => $market,
    'cargoUsed' => cargoUnits($state['cargo']),
]);
