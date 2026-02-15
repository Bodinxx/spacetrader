# Space Trader (PHP + Vanilla JS)

A browser game inspired by classic Space Trader gameplay:

- Travel between planets
- Buy and sell cargo
- Manage fuel, cargo space, and cash
- Persistent save file backed by JSON

## Stack

- PHP 8+ for API and game rules
- Vanilla JavaScript for UI logic
- JSON files as a lightweight data store

## Run locally

```bash
php -S 0.0.0.0:8000
```

Open: http://localhost:8000

## Data files

- `data/planets.json` – world map/planet metadata
- `data/goods.json` – trade goods and price model inputs
- `data/default_state.json` – new game template
- `data/savegame.json` – current save (generated at runtime)
