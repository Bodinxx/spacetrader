# Space Trader (PHP + Vanilla JS)

Web-based Space Trader style game (no React) with JSON-backed data.

## Features

- 100 planets/stations in a galaxy map
- Clickable graphical map that only allows in-range jumps
- Buy/sell commodity market economy
- Ship upgrades: weapons and shields
- Graphical combat encounters vs Pirates, Traders, and Military
- JSON persistence (`data/savegame.json`)

## Tech

- PHP 8+ API/game rules
- Vanilla JavaScript UI + Canvas rendering
- JSON files as the data store

## Run

```bash
php -S 0.0.0.0:8000
```

Open: <http://localhost:8000>
