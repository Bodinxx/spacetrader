const state = {
  data: null,
};

const elements = {
  stats: document.getElementById('stats'),
  marketRows: document.getElementById('market-rows'),
  travelList: document.getElementById('travel-list'),
  message: document.getElementById('message'),
  fuelAmount: document.getElementById('fuel-amount'),
  refuelBtn: document.getElementById('refuel-btn'),
  resetBtn: document.getElementById('reset-btn'),
};

function setMessage(text, isError = false) {
  elements.message.textContent = text;
  elements.message.classList.toggle('error', isError);
}

async function api(action, payload = null) {
  const options = {
    method: payload ? 'POST' : 'GET',
    headers: { 'Content-Type': 'application/json' },
  };

  if (payload) {
    options.body = JSON.stringify(payload);
  }

  const response = await fetch(`api.php?action=${action}`, options);
  const data = await response.json();

  if (!response.ok) {
    throw new Error(data.error || 'Request failed.');
  }

  return data;
}

function renderStats() {
  const { state: player, cargoUsed } = state.data;

  elements.stats.innerHTML = `
    <article><strong>Turn</strong><span>${player.turn}</span></article>
    <article><strong>Location</strong><span>${state.data.currentPlanet.name}</span></article>
    <article><strong>Cash</strong><span>${player.cash} cr</span></article>
    <article><strong>Fuel</strong><span>${player.fuel}/${player.maxFuel}</span></article>
    <article><strong>Cargo</strong><span>${cargoUsed}/${player.cargoCapacity}</span></article>
  `;
}

function renderMarket() {
  const goods = state.data.goods;
  const market = state.data.market;
  const cargo = state.data.state.cargo;

  elements.marketRows.innerHTML = goods.map((good) => {
    const owned = cargo[good.id] || 0;
    const price = market[good.id];

    return `
      <tr>
        <td>${good.name}</td>
        <td>${price} cr</td>
        <td>${owned}</td>
        <td>
          <button data-buy="${good.id}">Buy 1</button>
          <button data-sell="${good.id}">Sell 1</button>
        </td>
      </tr>
    `;
  }).join('');
}

function renderTravel() {
  const currentId = state.data.state.location;
  const planets = state.data.planets;

  elements.travelList.innerHTML = planets.map((planet) => {
    const current = planet.id === currentId;

    if (current) {
      return `<div class="travel-item"><strong>${planet.name}</strong><span>Current planet</span></div>`;
    }

    return `
      <div class="travel-item">
        <div>
          <strong>${planet.name}</strong>
          <p>${planet.description}</p>
        </div>
        <button data-travel="${planet.id}">Jump</button>
      </div>
    `;
  }).join('');
}

function bindRowActions() {
  for (const button of elements.marketRows.querySelectorAll('button[data-buy]')) {
    button.onclick = () => trade('buy', button.dataset.buy);
  }

  for (const button of elements.marketRows.querySelectorAll('button[data-sell]')) {
    button.onclick = () => trade('sell', button.dataset.sell);
  }

  for (const button of elements.travelList.querySelectorAll('button[data-travel]')) {
    button.onclick = () => travel(button.dataset.travel);
  }
}

async function refresh(message = '') {
  try {
    state.data = await api('status');
    renderStats();
    renderMarket();
    renderTravel();
    bindRowActions();
    if (message) {
      setMessage(message, false);
    }
  } catch (error) {
    setMessage(error.message, true);
  }
}

async function trade(type, goodId) {
  try {
    await api(type, { goodId, quantity: 1 });
    await refresh(`${type === 'buy' ? 'Bought' : 'Sold'} 1 unit of ${goodId}.`);
  } catch (error) {
    setMessage(error.message, true);
  }
}

async function travel(destination) {
  try {
    const res = await api('travel', { destination });
    state.data = res;
    renderStats();
    renderMarket();
    renderTravel();
    bindRowActions();
    setMessage(res.state.lastEvent || `Arrived at ${res.currentPlanet.name}.`);
  } catch (error) {
    setMessage(error.message, true);
  }
}

async function refuel() {
  const amount = parseInt(elements.fuelAmount.value, 10) || 1;

  try {
    await api('refuel', { amount });
    await refresh(`Refueled ${amount} units.`);
  } catch (error) {
    setMessage(error.message, true);
  }
}

async function reset() {
  try {
    await api('reset', {});
    await refresh('Save reset.');
  } catch (error) {
    setMessage(error.message, true);
  }
}

elements.refuelBtn.onclick = refuel;
elements.resetBtn.onclick = reset;

refresh();
