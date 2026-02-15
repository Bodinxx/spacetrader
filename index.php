<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Space Trader PHP</title>
  <link rel="stylesheet" href="public/css/styles.css" />
</head>
<body>
  <main class="app">
    <header>
      <h1>Space Trader (PHP + JS)</h1>
      <p>Buy low, sell high, survive hyperspace.</p>
    </header>

    <section class="stats" id="stats"></section>

    <section class="panel">
      <h2>Market</h2>
      <table>
        <thead>
          <tr>
            <th>Good</th>
            <th>Price</th>
            <th>Owned</th>
            <th>Trade</th>
          </tr>
        </thead>
        <tbody id="market-rows"></tbody>
      </table>
    </section>

    <section class="grid">
      <section class="panel">
        <h2>Travel</h2>
        <div id="travel-list"></div>
      </section>

      <section class="panel">
        <h2>Ship Services</h2>
        <div class="controls">
          <label for="fuel-amount">Fuel Units</label>
          <input id="fuel-amount" type="number" min="1" value="3" />
          <button id="refuel-btn">Refuel</button>
        </div>
        <button id="reset-btn" class="danger">Reset Save</button>
      </section>
    </section>

    <p id="message" class="message"></p>
  </main>

  <script src="public/js/game.js"></script>
</body>
</html>
