

# Galactic Merchant

## Comprehensive Product Requirements and Technical Specification

Legacy Foundations and 2026 Enhanced Design

| Document control | Value |
|---|---|
| Audience | Solo developer; future AI-assisted coding agents |
| Product | Single-player, browser-based, non-subscription game |
| Baseline reference | Android Space Trader v1.3.5, package com.brucelet.spacetrader |
| Originality rule | Mechanics may inspire; names, writing, art, interface, and code must be original |
| Specification status | Master specification v1.0 — design baseline |
| Date | 26 July 2026 |

#### Design north star

A replayable, funny, modern-retro space-trading sandbox that is easy to begin, rich enough to sustain a days-long career, and built from portable data and understandable web technology.

### Contents and How to Use This Specification
This living master specification combines product intent, game rules, implementation boundaries, representative data contracts, verification requirements, and a phased solo-development plan. Requirement identifiers are stable and should be referenced in commits, tests, change notes, and AI coding prompts.

| Part | Coverage |
|---|---|
| I. Product | Vision, scope, modes, priorities, users, stories |
| II. System | Architecture, data, saves, administration, privacy |
| III. Game design | Galaxy, economy, commander, law, ships, crew, contracts, combat, wars |
| IV. Experience | Responsive interface, themes, accessibility, audio, writing |
| V. Delivery | Formulas, schemas, wireframes, roadmap, acceptance and testing |
| VI. Governance | Traceability, assumptions, open design questions |

### Requirement metadata
| Field | Meaning |
|---|---|
| Label | LEGACY, ENHANCED-2026, SHARED, or FUTURE |
| Priority | Must, Should, Could, Won’t Have This Release, or Future Candidate |
| Verification | Test, Inspection, Analysis, Demonstration, or Content review |

**Normative language**: `shall` is mandatory, `should` is recommended, and `may` is optional. Representative schemas are contractual shapes but may gain backward-compatible fields.

## 1. Executive Summary
Galactic Merchant is an original single-player web strategy game inspired by the compact trading loop, replayability, and humorous encounters of a classic Android space-trading game. A campaign generates 100 connected star systems from a 1,000-location catalogue using a shareable seed. Players trade twelve commodities, manage one evolving ship and a small named crew, accept passenger and relocation contracts, navigate law and reputation, fight or board opponents, and choose when to retire.

Legacy Mode is both the implementation baseline and a permanent rules preset: it preserves a brisk, legible, balance-first trading experience through a modern interface. Enhanced-2026 layers on tactical combat, ship rooms, colonist logistics, personalities, wars, richer missions, and presentation without turning the product into multiplayer, a service game, an idle game, or an account platform.

**`GM-PRD-001` [SHARED | Must | Test]** The product shall be free of subscription mechanics and support open-ended single-player campaigns.
**`GM-PRD-002` [SHARED | Must | Test]** The product shall prioritize replayability and humour while keeping trading decisions understandable.
**`GM-PRD-003` [SHARED | Must | Test]** All protected source-game names, text, art, UI layouts, and code shall be replaced with original Galactic Merchant content.

## 2. Product Vision and Principles
| Principle | Principle |
|---|---|
| Easy to enter | Guest-first play; no player account; clear first trade; three difficulty presets. |
| Portable ownership | Local saves plus encrypted/exportable `.galactic` files. |
| Seeded replayability | Shareable seeds produce deterministic galaxies and starting state. |
| Consequential travel | Fuel, routes, markets, time, encounters, contracts, and wars advance together. |
| Human-sized complexity | Range bands rather than a grid; one ship; small named crew; visible probabilities. |
| Funny, not frivolous | Lighthearted retro adventure with grounded rules and jokes in moderation. |
| Content-driven growth | JSON definitions and admin editing allow expansion without rewriting engines. |

**`GM-PRD-004` [SHARED | Must | Test]** A new player shall be able to create or quick-start a campaign without registration.
**`GM-PRD-005` [SHARED | Must | Test]** The design shall support satisfying short visits without timers, energy systems, or logged-out progress.
**`GM-PRD-006` [LEGACY | Must | Test]** Unconfirmed legacy behavior shall be replaced by the most balanced equivalent and recorded for tuning.

## 3. Scope, Modes, and Priority Model
### 3.1 In scope
- Responsive desktop, phone, and tablet browser play; landscape-first.
- Trading, travel, encounters, reputation, retirement, saves, import/export, themes, and accessibility.
- Enhanced systems: crews, modular room interiors, contracts, combat and boarding, dynamic wars, deeper missions.
- A PHP administration portal for master JSON content and transparent anonymous analytics.


### 3.2 Explicitly out of scope
- Multiplayer, guilds, player trading, shared markets, competitive seasons, and online leaderboards.
- Native Android/iOS/desktop clients, React/Vue/other front-end frameworks, subscriptions, advertising, and background music.
- Required accounts, cloud saves, real-time logged-out simulation, or player influence over war outcomes.
- Walkable ship interiors and colony-growth simulation in the committed Enhanced-2026 release.

### 3.3 Mode definitions
| Label | Definition |
|---|---|
| LEGACY | Classic-balance rules preset and minimum development baseline; modern UI retained; enhancements may be disabled. |
| ENHANCED-2026 | Longer, deeper preset enabling expanded combat, crew, rooms, contracts, wars, and presentation. |
| SHARED | Infrastructure or experience required by both modes. |
| FUTURE | Schema-ready or documented extension not committed to the current enhanced release. |

### 3.4 MoSCoW-plus
| Priority | Rule |
|---|---|
| Must Have | Required for the stated milestone or release to be accepted. |
| Should Have | High-value; may move only with an explicit scope decision. |
| Could Have | Useful enhancement after all Must/Should acceptance gates pass. |
| Won’t Have This Release | Explicit exclusion that prevents accidental scope growth. |
| Future Candidate | Direction preserved in schemas or questions; not scheduled. |

## 4. Users, Profiles, and Stories
### 4.1 User profiles
| Profile | Needs |
|---|---|
| First-time commander | Quick start, plain explanations, visible risks, forgiving Casual mode. |
| Returning strategist | Fast load, remembered settings, market history, keyboard shortcuts. |
| Legacy enthusiast | Familiar balance and loop without copied presentation or text. |
| Sandbox storyteller | Named crew, ethical choices, humorous events, open-ended retirement. |
| Accessibility-focused player | Text scaling, high contrast, colour-safe cues, non-colour indicators. |
| Administrator/developer | Safe content editing, validation, preview, rollback, portable data packs. |

### 4.2 Representative user stories
| ID | Story |
|---|---|
| US-01 | As a new player, I can select a quick-start commander and complete a profitable first trade. |
| US-02 | As a strategist, I can compare purchased intelligence, fuel cost, legality, and route risk before travelling. |
| US-03 | As a mobile player, I can swipe among complete views without losing context. |
| US-04 | As a trader, my bulk buying and selling affects finite local supply and price. |
| US-05 | As a captain, I can assign one crew member to multiple roles and understand the efficiency penalty.| 
| US-06 | As a passenger carrier, I can evaluate berths, Food, Water, life support, deadlines, safety, and morale.| 
| US-07 | As an outlaw, I can pursue smuggling or piracy as a viable career and later seek redemption.| 
| US-08 | As a combatant, I can manage range, systems, equipment, surrender, flight, and boarding.| 
| US-09 | As a player, I can export a .galactic save and manually import it on another device.| 
| US-10 | As a retiring commander, I receive score, statistics, local records, exportable history, and a humorous epilogue.| 
| US-11 | As an administrator, I can validate and preview a content pack before publishing it.| 

## 5. Technical Architecture
### 5.1 Runtime boundaries
The client is a single-page application composed of native ES modules. PHP supplies the boot document, static assets and versioned JSON, and exposes tightly scoped administration, password recovery, analytics, and content-publication endpoints. Authoritative campaign state and calculations remain in JavaScript; the server is not a gameplay authority.
| Layer | Responsibilities | Prohibitions |
|---|---|---|
| HTML/CSS | Semantic shell, responsive layout, themes, accessible controls | No game rules in markup |
| Vanilla JS modules | State, simulation, seeded RNG, UI controllers, persistence, validation | No framework or global mutable state |
| JSON data packs | Planets, markets, ships, missions, text, themes, balance values | No executable code |
| Plain PHP | Bootstrap/config, data delivery, admin, analytics, backups | No player gameplay processing |
| Server filesystem | Published packs, staging, backup generations, aggregate logs | No player save storage |

### 5.2 Suggested module map
```
{  
  "app/": {  
    "bootstrap.js": "version negotiation, dependency wiring, router",  
    "core/": [  
      "event-bus.js",  
      "store.js",  
      "seeded-rng.js",  
      "clock.js",  
      "rules.js"  
    ],  
    "game/": [  
      "galaxy.js",  
      "market.js",  
      "travel.js",  
      "encounters.js",  
      "combat.js",  
      "contracts.js",  
      "crew.js",  
      "wars.js",  
      "retirement.js"  
    ],  
    "data/": [  
      "loader.js",  
      "schema-validator.js",  
      "migrations.js"  
    ],  
    "persistence/": [  
      "local-saves.js",  
      "galactic-file.js",  
      "crypto-envelope.js"  
    ],  
    "ui/": [  
      "router.js",  
      "panels.js",  
      "views/",  
      "components/",  
      "themes.js",  
      "a11y.js"  
    ],  
    "telemetry/": [  
      "consent.js",  
      "analytics.js"  
    ]  
  }  
}
```
**`GM-FR-001` [SHARED | Must | Test]** The browser application shall load once and change views without full-page navigation.
**`GM-NFR-001` [SHARED | Must | Test]** Game modules shall expose narrow interfaces and avoid implicit global state.
**`GM-NFR-002` [SHARED | Must | Test]** A deterministic seeded random generator shall be injected into all simulation systems.
**`GM-API-001` [SHARED | Must | Test]** PHP endpoints shall return JSON with explicit status, error code, schema version, and request correlation ID.

### 5.3 Initial-load-only connectivity
1. Browser requests the boot page and cache-busted manifest.
2.	Client retrieves required versioned JSON packs and validates hashes/schema versions.
3.	After readiness, temporary connection loss does not stop the active session.
4.	Reopening or refreshing requires reconnection; the product is not installed as an offline PWA.
5.	Local saves remain on-device and become available after the next successful boot.

**`GM-FR-002` [SHARED | Must | Test]** A temporary loss of connectivity after a successful boot shall not block gameplay that does not require admin or analytics access.
**`GM-NFR-003` [SHARED | Must | Test]** The boot process shall fail safely with a plain explanation and retry action if required content cannot be loaded or validated.
**`GM-NFR-004` [SHARED | Should | Analysis]** The initial compressed boot payload should remain below 5 MB excluding optional illustration and audio packs.

## 6. Administration and Content Pipeline
### 6.1 Authentication
The portal has exactly one administrator identity identified by email. The password is stored only as a modern adaptive hash. Forgot-password uses a short-lived, single-use opaque token delivered to that email. Recovery responses do not reveal whether an email exists.

**`GM-SEC-001` [SHARED | Must | Test]** The admin portal shall use one email-based account, secure session cookies, CSRF protection, rate limiting, and inactivity expiry.
**`GM-SEC-002` [SHARED | Must | Test]** Forgot-password tokens shall be single-use, stored hashed, expire within 30 minutes, and invalidate existing reset tokens when used.
**`GM-SEC-003` [SHARED | Must | Test]** Administrative writes shall be denied unless authentication, authorization, CSRF, schema validation, and optimistic version checks pass.

### 6.2 Editor capabilities
- Structured forms for planets/locations, commodities, ships, crew templates, missions, encounters, themes, and dialogue.
- Advanced raw JSON editor with prominent warning and schema-aware error positions.
- Validation before staging or publishing, including IDs, references, ranges, uniqueness, and cross-pack integrity.
- Automatic immutable backup before every publish; configurable retention, minimum 20 generations.
- Content-pack import/export with manifest, schema version, checksums, dependency list, and provenance.
- Preview environment using staging data and an isolated seed before atomic publication.

**`GM-API-002` [SHARED | Must | Test]** Publication shall use write-to-temporary, validate, checksum, and atomic rename semantics.
**`GM-DATA-001` [SHARED | Must | Test]** Every content entity shall have a stable namespaced ID and a content schema version.
**`GM-TEST-001` [SHARED | Must | Test]** A rejected content pack shall leave the current published pack byte-for-byte unchanged.

## 7. Campaign and Save Architecture
### 7.1 Slots and lifecycle
**`GM-FR-003 `[SHARED | Must | Test]** The client shall support at most three campaign slots.
**`GM-FR-004` [SHARED | Must | Test]** Autosave shall occur after all major state changes, including creation, transaction, arrival, encounter resolution, contract change, equipment change, combat resolution, arrest, and retirement.
**`GM-FR-005` [SHARED | Must | Test]** The player shall be able to export and import .galactic files and manually move them between devices.
**`GM-DATA-002` [SHARED | Must | Test]** Every save shall include `saveFormatVersion`, `gameVersion`, `contentPackVersion`, `seed`, RNG state, and migration history.

### 7.2 Save integrity envelope
Save encryption is a deterrent to casual editing, not a secrecy boundary. A browser-distributed key can be recovered by a determined user. The implementation should use Web Crypto with AES-GCM and an integrity-authenticated envelope; keys are derived from an application secret plus per-file salt. No sensitive personal data belongs in a campaign.
```
{
  "format": "galactic-save",
  "envelopeVersion": 1,
  "kdf": {
    "name": "PBKDF2",
    "hash": "SHA-256",
    "iterations": 210000,
    "salt": "base64"
  },
  "cipher": {
    "name": "AES-GCM",
    "iv": "base64",
    "ciphertext": "base64"
  },
  "metadata": {
    "saveFormatVersion": 3,
    "gameVersion": "1.0.0",
    "slotName": "Commander Nova",
    "exportedAt": "ISO-8601"
  }
}
```
**`GM-SEC-004` [SHARED | Must | Test]** Import shall reject malformed, unauthenticated, oversized, or unsupported save envelopes without modifying existing slots.
**`GM-SEC-005` [SHARED | Must | Test]** Import processing shall apply explicit size, depth, string-length, and array-length limits.
**`GM-DATA-003` [SHARED | Must | Test]** Migrations shall be sequential, idempotent where practical, test-fixtured, and never silently discard unrecognized player-owned state.

## 8. Galaxy Generation and Navigation
### 8.1 Generation contract
- Each campaign contains exactly 100 selected systems from a master catalogue of at least 1,000 repeatable locations.
- Seed determines catalogue selection, coordinates, galaxy shape, route graph, starting assignments, and initial market/event state.
- Launch shapes: Circular, Spiral, Twin Spiral, Clustered, and Ring.
- Balance quotas guarantee tech levels, governments, resource profiles, and functional services.
- Mission-critical roles are assigned to eligible generated locations, never hard-coded to absent names.

**`GM-GAME-001` [SHARED | Must | Test]** Galaxy generation shall be deterministic for the tuple (generatorVersion, contentPackVersion, seed, shape, difficulty, mode).
**`GM-GAME-002` [SHARED | Must | Test]** The generator shall create a connected route graph and reject or repair unreachable systems.
**`GM-GAME-003` [SHARED | Must | Test]** The generated galaxy shall guarantee banking/loans, insurance, shipyard, high-tech, agricultural, black-market, and mission-eligible locations.
**`GM-GAME-004` [SHARED | Must | Test]** Catalogue locations may recur across separate campaigns but may appear only once within a campaign unless explicitly modeled as linked locations.

### 8.2 Systems and locations
A system may contain a primary inhabited planet, orbital station, moon, asteroid facility, shipyard, military installation, derelict, or anomaly. The initial playable release exposes the primary destination; the schema retains all location types. A home “world” may be a station or other port.

**`GM-DATA-004` [SHARED | Must | Test]** System data shall distinguish spatial system coordinates from visitable location records.
**`GM-GAME-005` [SHARED | Must | Test]** Character creation shall select a home archetype—Core World, Frontier Colony, Industrial World, Agricultural World, or Independent Port—and resolve it to an eligible generated location.

### 8.3 Travel
Ships may travel directly to any system within fuel range. Hyperspace routes are advantageous, not mandatory: they reduce fuel use and/or travel time. Travel consumes game days and advances markets, contracts, encounters, insurance, loans, and wars; nothing advances while logged out.

**`GM-GAME-006` [SHARED | Must | Test]** Route planning shall display distance, route bonus, estimated fuel, time, known legality, and known danger before confirmation.
**`GM-GAME-007` [ENHANCED-2026 | Should | Test]** Travel animation shall combine a skippable sequence, map movement, and encounter backdrop.
**`GM-GAME-008` [SHARED | Must | Test]** All travel mutations shall resolve as one recoverable state transition ending in autosave.

## 9. Economy and Trading
### 9.1 Commodities
| Commodity | Price band | Legal profile |
|---|---|---|
| Water| Staple| Usually legal| 
| Textiles| Low| Usually legal| 
| Food| Staple| Usually legal| 
| Minerals| Low-mid| Usually legal| 
| Entertainment| Mid| May be restricted
| Weapons| Mid-high| Law-dependent| 
| Medicine| Mid| Usually legal; emergency controls| 
| Machinery| High| Usually legal| 
| Narcotics| High| Law-dependent| 
| Robotics| High| Tech-controlled| 
| Electronics| High| Tech-controlled| 
| Luxury Goods| Very high| Tax/restriction-prone| 

**`GM-GAME-009` [SHARED | Must | Test]** The economy shall expose exactly these twelve provisional commodity categories at first release.
**`GM-GAME-010` [SHARED | Must | Test]** Weapons and Narcotics shall remain ordinary commodities whose legal state varies by jurisdiction.

### 9.2 Supply and price behavior
Markets advance only when the player travels. Each location has finite production and stock. Buying reduces stock and raises marginal price; selling increases stock and lowers marginal price. Travel ticks replenish or consume stock, apply event modifiers, and age intelligence. There is a random factor that will also be added to or subtracted from the stock levels to account for "*other traders*."

**`GM-GAME-011` [SHARED | Must | Test]** The transaction preview shall show quantity, unit prices across the quantity curve, total, cargo impact, legality, and resulting stock.
**`GM-GAME-012` [SHARED | Must | Test]** Markets shall support drought, plague, industrial boom, war, embargo, labour strike, and festival events.
**`GM-GAME-013` [SHARED | Must | Test]** The player shall not receive universal live prices; current and remote prices shall require local presence, remembered observations, or purchased intelligence.
**`GM-GAME-014` [SHARED | Must | Test]** Profit assistance shall vary by difficulty, equipment, and crew Trading/Navigation capability.

### 9.3 Economy formulas
All coefficients are data-driven tuning parameters. Monetary arithmetic uses integer credits; display rounding occurs only after computation.

- **Reference price**: Pbase = round(Bcommodity × Ttech × Ggovernment × Rresource × Eevent)
- **Stock pressure**: S = clamp((Qtarget − Qstock) / max(Qtarget, 1), −0.75, +2.00)
- **Marginal unit i**: P(i) = max(1, round(Pbase × (1 + Esupply × (S + i / max(Qtarget,1)))))
- **Replenishment per travel tick**: Q' = clamp(Q + Production − Consumption + EventDelta, 0, Qcapacity)
- **Displayed estimate**: Pestimate = round(Ptrue × (1 + U[−ε,+ε])); ε decreases with intelligence tier, difficulty assistance, equipment, and crew skill.

**`GM-TEST-002`  [SHARED | Must | Test]** Economy tests shall prove price monotonicity under bulk buying/selling, stock bounds, deterministic ticks, and integer-credit invariants.

## 10. Commander Creation, Skills, and Difficulty
### 10.1 Creation

**`GM-FR-006` [SHARED | Must | Test]** Players shall choose a custom commander or one of six quick-start commanders.
**`GM-GAME-015` [SHARED | Must | Test]** The six quick starts shall represent Merchant, Pilot, Veteran, Diplomat, Smuggler, and Engineer backgrounds, each with original portrait, personality, ship name, biography, and balanced benefits.
**`GM-GAME-016` [SHARED | Must | Test]** Custom creation shall include name, pronouns, portrait, starting bonus/background, personality, home archetype, Casual/Standard/Veteran difficulty, and ship name.

### 10.2 Skills
| Skill | Primary uses |
|---|---|
| Piloting | Evasion, manoeuvring, escape |
| Combat | Accuracy, targeting, boarding violence |
| Trading | Prices, negotiation, profit assistance |
| Engineering | Repair, life support, module efficiency |
| Diplomacy | Contracts, surrender, inspections |
| Navigation | Routes, travel, intelligence |
| Medicine | Injury, illness, colonist health |
| Security | Inspection evasion, boarding, prisoner control |

**Effective skill** = commander skill + weighted crew contribution + equipment + context − multi-role fatigue/assignment penalties. Values are clamped to the rule-defined range.

**`GM-GAME-017` [SHARED | Must | Test]** Backgrounds shall mix small permanent bonuses and starting resources/equipment without creating a mandatory optimal choice.
**`GM-GAME-018` [SHARED | Must | Test]** Difficulty shall affect assistance, penalties, uncertainty, and recovery—not hidden rule exceptions.

## 11. Reputation, Law, Crime, and Redemption
### 11.1 Galactic Reputation

Galactic Reputation ranges from −100 to +100. Neutral is 0; a typical new commander begins near +5, modified by background. No separate faction-standing meters exist.
| Range | Band |
|---|---|
| −100 to −76 | Galactic Menace |
| −75 to −41 | Wanted Criminal |
| −40 to −11 | Suspected Outlaw |
| −10 to +10 | Neutral |
| +11 to +40 | Trusted |
| +41 to +75 | Honoured |
| +76 to +100 | Exemplary Citizen |

**`GM-GAME-019` [SHARED | Must | Test]** Reputation changes shall be event-sourced with reason, magnitude, location, and resulting value.
**`GM-GAME-020` [SHARED | Must | Test]** Smuggler shall begin below the common +5 baseline; Diplomat and Veteran shall begin above it; final values remain balance data.

### 11.2 Legal states and consequences
| State | Meaning
|---|---|
| Legal everywhere | No ordinary possession/trade offence. |
| Illegal everywhere | Possession/trade is always an offence. |
| Jurisdiction-dependent | State follows current government or local law. |
| Permit required | Legal only with valid permit and quantity/use constraints. |
| Tolerated | Not arrested by default but may damage reputation or service access. |

**`GM-GAME-021` [SHARED | Must | Test]** Arrest outcomes shall scale by severity and may include fines, seizure, confiscation, imprisonment days, reputation loss, mission failure, ship seizure, forced-labour events, or escape opportunities.
**`GM-GAME-022` [ENHANCED-2026 | Must | Test]** Piracy, smuggling, bribery, forgery, and black-market trading shall be viable long-term strategies.
**`GM-GAME-023` [ENHANCED-2026 | Must | Test]** Redemption shall be available through fines, legal missions, pardons, or service.

## 12. Ships, Equipment, Rooms, and Ownership
The player owns one active ship. The planned roster spans courier, shuttle, freighter, passenger liner, smuggler, patrol ship, exploration vessel, heavy merchant, armed trader, and luxury transport. Exact models and statistics remain a balance appendix topic inside this living document.

**`GM-GAME-024` [ENHANCED-2026 | Must | Test]** Ships shall use category hardpoints/slots plus upgrade levels.
**`GM-GAME-025` [ENHANCED-2026 | Must | Test]** Upgradeable modules shall be represented as rooms in a strategic interior view.
**`GM-GAME-026` [ENHANCED-2026 | Must | Test]** Room state shall show assigned crew, operational capacity, power, damage, repair progress, and system effects.
**`GM-GAME-027` [ENHANCED-2026 | Could | Test]** Equipment should visibly alter ship illustrations where asset cost permits; mechanical clarity shall not depend on visual alteration.
**`GM-GAME-028` [ENHANCED-2026 | Must | Test]** Captured ships shall allow context-dependent salvage, remote/port sale, replacement of current ship, abandonment, or towing when equipped.

### 12.1 Representative room model
| Room/module | Functions | Damage effects |
|---|---|---|
| Bridge | Navigation, command, targeting | Reduced actions, route/accuracy penalties |
| Engineering | Power, repair, efficiency | Lower output; cascading failures |
| Cargo bay | Commodity storage | Cargo damage/loss |
| Passenger berths | Passenger capacity, morale | Contract/safety penalties |
| Life support / cryo | Consumption efficiency, survival | Illness, morale loss, fatalities |
| Weapons / shields | Combat output/defence | Disabled attacks or exposed hull |
| Medical bay | Treatment | Slower recovery, higher mortality |
| Security | Prisoners, boarding defence | Escape/unrest/boarding penalties |

## 13. Crew and Personalities
**`GM-GAME-029` [ENHANCED-2026 | Must | Test]** Crew shall be a small roster of individually named handcrafted/procedural characters.
**`GM-GAME-030` [ENHANCED-2026 | Must | Test]** Roles shall include Pilot, Engineer, Gunner, Medic, Navigator, Security Officer, Merchant, Diplomat, and Passenger Steward.
**`GM-GAME-031` [ENHANCED-2026 | Must | Test]** One person may hold multiple roles, with transparent efficiency loss based on workload and simultaneity.
**`GM-GAME-032` [ENHANCED-2026 | Must | Test]** Crew shall support traits, likes/dislikes, morale, loyalty, personal missions, relationships, humorous dialogue, departure, betrayal, injury, and permanent death.

**Role efficiency**
`Efficiency(role)` = clamp(BaseAvailability × SkillFit × Morale × Health × WorkloadPenalty × RoomCondition, 0, 1.25)
For `n` concurrent assigned roles, default WorkloadPenalty = 1 / (1 + 0.35 × (n − 1)); critical simultaneous actions may add an additional penalty.

## 14. Passenger, Colonist, Refugee, and Prisoner Contracts
One contract engine supports passenger, colonist, refugee, prisoner/detainee, and migrant categories. Categories change legality, urgency, capacity, morale, safety, reward, and ethical choices. Colony growth is a Future Candidate and does not occur in the committed release.

**`GM-GAME-033` [ENHANCED-2026 | Must | Test]** Contracts shall include category, group size, origin, destination, payment, Food/Water requirements, deadline when applicable, safety target, required ship rating, legal restrictions, and morale.
**`GM-GAME-034` [ENHANCED-2026 | Must | Test]** Transport capacity shall require both passenger/secure berths and adequate life-support capacity.
**`GM-GAME-035` [ENHANCED-2026 | Must | Test]** Food and Water shall be consumed from ordinary cargo; life support and cryogenic equipment shall modify consumption and safety.
**`GM-GAME-036` [ENHANCED-2026 | Must | Test]** Risks shall include delay, illness, piracy, life-support failure, shortage, unrest, unsafe destination, and fraudulent/illegal contracts.
**`GM-GAME-037` [ENHANCED-2026 | Must | Test]** Ethical choices shall include refugees, dangerous routes, overcrowding, refusal, and safety diversions.
**`GM-GAME-038` [ENHANCED-2026 | Must | Test]** Outcomes may change Galactic Reputation, humanitarian record, merchant record, passenger-service rating, and narrative flags, but not a general faction-standing meter.

### 14.1 Consumption and morale formulas
**Daily requirement:**
Units/day = ceil(Passengers × BaseRate × LifeSupportFactor × CryoFactor × DamageFactor × DifficultyFactor)

**Morale change:**
ΔM = Comfort + Stewardship + GoodNews − Delay − Danger − Shortage − Injury − Overcrowding; M' = clamp(M + ΔM, 0, 100)

**Contract payout:**
Payout = Base × Distance × Risk × Category × ShipRating × DeadlineResult × SafetyResult + ethical/mission modifiers

## 15. Encounters, Combat, Boarding, and Defeat
### 15.1 Encounter classes

Travel may generate police, pirate, trader, special-character, distress, environmental, mission, and war encounters. Encounter weights use route, government, reputation, cargo legality, equipment, events, and seeded randomness.

**`GM-GAME-039` [LEGACY | Must | Test]** Legacy encounters shall preserve the police/pirate/trader loop while using original names, writing, art, and balanced equivalents.
**`GM-GAME-040` [SHARED | Must | Test]** Encounter selection and outcomes shall be reproducible from a saved RNG state.

### 15.2 Combat
Combat is turn-based with a simplified animated two-ship panel and Long, Medium, and Close range bands. A typical ordinary battle should last two to three minutes.
| Action | Rules intent | 
|---|---|
| Fire | Weapon and range restrictions; selected or automatic target | 
| Evade | Improve defence; trade accuracy/position | 
| Change range | Close or open distance against opposed manoeuvre | 
| Target system | Accuracy penalty; potential room/system damage | 
| Use equipment | Consumables, countermeasures, scans, emergency systems | 
| Repair | Crew/module action with interruption risk | 
| Scan | Reveal probabilities, cargo, systems, intent | 
| Demand surrender | Diplomacy/reputation/damage check | 
| Flee | Engine, range, route, pilot, and opponent check | 
| Board | Close range; disabled/consenting target and tactical choices |

**`GM-GAME-041` [ENHANCED-2026 | Must | Test]** Combat shall present visible hit, escape, surrender, and boarding probabilities or bounded estimates.
**`GM-GAME-042` [ENHANCED-2026 | Must | Test]** Damage shall affect rooms/systems including engines, weapons, shields, cargo, life support, and navigation.
**`GM-GAME-043` [ENHANCED-2026 | Must | Test]** Crew skill, health, morale, assignment, and room condition shall influence combat.

### 15.3 Combat formulas
**Hit chance:**
Phit = clamp(Waccuracy + Aattacker − Edefender − RangePenalty − TargetPenalty + StatusMods, 0.05, 0.95)

**Damage:**
D = max(0, round((WeaponBase × RangeFactor × CritFactor) − EffectiveShield)); overflow damages hull and selected/weighted rooms.

**Range contest:**
Score = Piloting + Engine + Crew + ActionBonus + d20; higher score changes one band; ties preserve range.

**Escape:**
Pescape = logistic((Pilot + Engine + Range + RouteKnowledge) − (OpponentPilot + Interdiction + Damage))

### 15.4 Boarding
**`GM-GAME-044` [ENHANCED-2026 | Must | Test]** Boarding shall be a short choice-based encounter using crew assignments, equipment, visible probabilities, and consequential casualties.
**`GM-GAME-045` [ENHANCED-2026 | Must | Test]** Boarding may cause permanent crew death and may transfer cargo, equipment, prisoners, salvage rights, or ship disposition choices.

### 15.5 Defeat
Defeat depends on opponent and circumstance: destruction and escape-pod recovery, surrender, capture/imprisonment, cargo/equipment loss, rescue with debt, or confirmed commander death. Confirmed death ends the save; recoverable defeat continues. Insurance and banking follow legacy-inspired balance with original implementation.

**`GM-GAME-046` [SHARED | Must | Test]** Defeat resolution shall disclose cause, losses, time, reputation, and recovery path before autosave.

## 16. Missions, Wars, Banking, and Retirement
### 16.1 Missions

**`GM-GAME-047` [SHARED | Must | Test]** Special missions shall be mechanically inspired but use original names, text, characters, and mission locations.
**`GM-GAME-048` [SHARED | Must | Test]** Missions requiring a location archetype shall bind to an eligible generated location.
**`GM-GAME-049` [SHARED | Must | Test]** Mission definitions shall support prerequisites, stages, choices, timers, encounters, rewards, penalties, and retirement flags.

### 16.2 Dynamic wars
Wars may occur between individual worlds, government types, or named factions. They alter prices, safety, police, pirates, contracts, missions, ownership, and technology. The player can participate in related commerce and missions but cannot materially determine a war’s outcome.

**`GM-GAME-050` [ENHANCED-2026 | Must | Test]** The galaxy map shall show conflicts, blockades, danger zones, and contested systems.
**`GM-GAME-051` [ENHANCED-2026 | Must | Test]** War simulation may permanently change control, government, or technology according to seeded system simulation, not player influence.
**`GM-GAME-052` [ENHANCED-2026 | Must | Test]** War state shall advance only with in-game travel time.

### 16.3 Banking, insurance, and loans
**`GM-GAME-053` [LEGACY | Must | Test]** Banking, insurance, loans, interest, premiums, claims, and default consequences shall be retained as legacy-inspired systems with tuned original rules.
**`GM-GAME-054` [SHARED | Must | Test]** Financial obligations shall advance in game days and never in real logged-out time.

### 16.4 Retirement
**`GM-GAME-055` [SHARED | Must | Test]** The campaign shall remain open-ended and permit voluntary retirement when eligibility rules are met.
**`GM-GAME-056` [SHARED | Must | Test]** Retirement shall generate final score, career statistics, humorous summary, local record entry, and exportable campaign history.

## 17. Interface and Interaction
### 17.1 Desktop layout

Landscape desktop uses a command console: top status bar; left navigation/map; centre active view; right ship/cargo/crew/location; bottom event log and contextual actions. Panels are resizable and collapsible, with safe minimum sizes and reset-layout.

**`GM-UI-001` [SHARED | Must | Test]** The interface shall remain usable from 320 CSS px wide upward and shall optimize for landscape desktop.

**`GM-UI-002` [SHARED | Must | Test]** Portrait mode shall remain playable while showing a dismissible recommendation to rotate.

**`GM-UI-003` [SHARED | Must | Test]** Desktop panel sizes, collapsed state, density, and theme shall persist locally and within campaign settings.

### 17.2 Phone landscape
**Swipe order**: Command, Market, Navigation, Ship, Crew, Missions, Log. Persistent view indicators and non-gesture navigation buttons are required. Combat temporarily replaces the view stack with a dedicated interface.

**`GM-UI-004` [SHARED | Must | Test]** Phone swipe gestures shall have equivalent visible controls and shall not conflict with essential browser gestures.
**`GM-UI-005` [ENHANCED-2026 | Must | Test]** Combat shall trap neither focus nor navigation; exiting combat returns the player to the prior view.

### 17.3 Desktop text wireframe
```
┌ Commander / Date / Credits / Reputation / Fuel / Alerts ┐  
├──────────────┬─────────────────────────────┬───────────────┤  
│ GALAXY MAP        │ ACTIVE VIEW                            │ SHIP / CARGO        │  
│ route + intel     │ market / travel / missions             │ CREW / PORT         │
│                   │ combat replaces this region            │                     │
├──────────────┴─────────────────────────────┴───────────────┤  
│ EVENT LOG  ACTIONS                                                                │
└────────────────────────────────────────────────────────────┘
```

### 17.4 Phone text wireframe
```
┌ Compact status + alerts ───────┐
│ [‹]  MARKET  2/7  [›]             │
│                                   │
│  single complete view             │
│  with local actions               │
│                                   │
├─────────────────────────┤
│ nav dots          | primary act   │
└─────────────────────────┘
Combat: dedicated full view with range, both ships, actions, log.
```

## 18. Themes, Accessibility, Audio, and Writing
### 18.1 Themes

**`GM-UI-006` [SHARED | Must | Test]** Initial presets shall be Retro Amber Terminal, Galactic Blue, and High Contrast.
**`GM-UI-007` [SHARED | Must | Test]** The theme editor shall expose accent, background, panel, text, font family, font size, border style, and interface density.
**`GM-UI-008` [SHARED | Must | Test]** Custom theme data shall be saved in settings and copied into campaign saves/exports.

### 18.2 Accessibility

**`GM-ACC-001` [SHARED | Must | Test]** The product shall provide adjustable text size without loss of content or function.
**`GM-ACC-002` [SHARED | Must | Test]** High-contrast and colour-blind-safe indicators shall use shape, icon, label, or pattern in addition to colour.
**`GM-ACC-003` [SHARED | Must | Test]** Controls shall have programmatic names, visible focus, logical focus order, and keyboard operation.
**`GM-ACC-004` [SHARED | Must | Test]** Plain-language explanations shall be available for formulas, legality, contracts, and irreversible choices.
**`GM-ACC-005` [SHARED | Should | Inspection]** The UI should meet WCAG 2.2 AA contrast, keyboard, reflow, target-size, and status-message expectations where applicable.
**`GM-ACC-006` [SHARED | Won’t Have This Release | Test]** A dedicated reduced-motion preference is Won’t Have This Release; essential state changes shall nevertheless remain understandable when animation is skipped.

### 18.3 Audio

**`GM-UI-009` [SHARED | Must | Test]** The game shall contain no background music.
**`GM-UI-010` [ENHANCED-2026 | Should | Test]** Interface, encounter, and combat sounds may be provided with independent master/effects/interface volume and mute controls.

<![endif]-->

### 18.4 Tone and humour

**`GM-PRD-007` [SHARED | Must | Test]** Writing shall blend lighthearted space adventure and modernized retro science fiction.
**`GM-PRD-008` [SHARED | Must | Test]** Humour may include dry bureaucracy, space-opera parody, absurd events, crew banter, item/planet descriptions, and restrained fourth-wall jokes.
**`GM-DATA-005` [SHARED | Must | Test]** Each of the 1,000 catalogue locations shall have an original short description.
**`GM-DATA-006` [SHARED | Must | Test]** Dialogue shall support templates and variables while avoiding repetitive or grammatically broken combinations.
**`GM-PRD-009` [SHARED | Must | Test]** Genre references shall be subtle and shall not directly name protected characters, settings, phrases, or distinctive assets.

## 19. Privacy, Analytics, and Security

### 19.1 Privacy

**`GM-NFR-005` [SHARED | Must | Test]** The product shall have no advertising, tracking cookies, sale of data, or player account information.
**`GM-API-003` [SHARED | Must | Test]** Anonymous analytics shall be opt-in or otherwise implemented only with an appropriate disclosed lawful basis and a clear settings control.
**`GM-API-004` [SHARED | Must | Test]** The disclosure shall enumerate every collected field and its purpose, retention, and aggregation behavior.
**`GM-SEC-006` [SHARED | Must | Test]** Application code shall not intentionally collect or log IP address, MAC address, precise location, fingerprint, email, commander name, save contents, or free-form player text in analytics.

A web server may see network addresses operationally. “*Excluding IP*” therefore requires server configuration: disable or anonymize access logs for analytics endpoints, prevent forwarding into application logs, and document any unavoidable hosting-layer retention. Browsers do not ordinarily expose MAC addresses.

### 19.2 Permitted representative analytics

- Random session identifier rotated frequently; game version; content version; coarse viewport class; locale/language.
- Screen/view events; aggregate session duration; difficulty/mode; chosen ship/background; anonymized failure/retirement categories.
- No market history, save payload, seed, exact timestamp trail beyond aggregation need, or persistent cross-site identifier.

**`GM-SEC-007` [SHARED | Must | Test]** Analytics ingestion shall enforce an allowlist schema, body limits, rate limits, origin checks, and log injection protections.
**`GM-SEC-008` [SHARED | Must | Test]** Admin JSON output shall be encoded safely; raw JSON content shall never be executed as HTML or JavaScript.
**`GM-SEC-009` [SHARED | Must | Test]** Production shall use HTTPS, restrictive Content Security Policy, nosniff, referrer policy, and secure cookie attributes.

## 20. Representative JSON Schemas
The following examples establish topology and naming conventions. Formal JSON Schema files shall use draft 2020-12 or a later agreed version, define required properties, reject unknown fields where safe, and centralize common types.

### 20.1 Planet/system and location
```
{
  "id": "system.aurora-reach",
  "schemaVersion": 1,
  "name": "Aurora Reach",
  "descriptionId": "desc.system.aurora-reach",
  "catalogueTags": [
    "core",
    "industrial"
  ],
  "techLevel": 6,
  "governmentId": "gov.merit-council",
  "resourceProfile": "resource.manufacturing",
  "coordinates": {
    "x": 0.0,
    "y": 0.0
  },
  "locations": [
    {
      "id": "location.aurora-port",
      "type": "orbital_station",
      "name": "Aurora Port",
      "services": [
        "market",
        "bank",
        "shipyard"
      ],
      "marketProfileId": "market.industrial-high"
    }
  ],
  "missionEligibility": [
    "advanced-tech",
    "banking"
  ]
}
```

### 20.2 Commodity
```
{
  "id": "commodity.medicine",
  "schemaVersion": 1,
  "name": "Medicine",
  "basePrice": 650,
  "techMin": 2,
  "productionTags": [
    "medical",
    "industrial"
  ],
  "consumptionTags": [
    "plague",
    "frontier"
  ],
  "elasticity": 0.18,
  "stockTarget": 40,
  "capacity": 120,
  "lawDefaults": "legal",
  "eventModifiers": {
    "plague": 2.4,
    "embargo": 1.6
  }
}
```

### 20.3 Ship
```
{
  "id": "ship.wayfarer",
  "schemaVersion": 1,
  "category": "courier",
  "name": "Wayfarer",
  "baseHull": 80,
  "fuelCapacity": 12,
  "baseRange": 14,
  "cargoCapacity": 12,
  "berths": 2,
  "roomSlots": [
    {
      "slot": "bridge",
      "allowed": [
        "bridge"
      ]
    },
    {
      "slot": "utility-a",
      "allowed": [
        "cargo",
        "life_support",
        "medical"
      ]
    }
  ],
  "hardpoints": {
    "weapon": 1,
    "shield": 1,
    "utility": 2
  },
  "crewCapacity": 3,
  "price": 18500
}
```

### 20.4 Crew
```
{
  "id": "crew.proc.7f1a",
  "schemaVersion": 1,
  "name": "Mira Quell",
  "pronouns": "they/them",
  "origin": "system.aurora-reach",
  "skills": {
    "piloting": 4,
    "combat": 2,
    "trading": 5,
    "engineering": 3,
    "diplomacy": 6,
    "navigation": 4,
    "medicine": 1,
    "security": 2
  },
  "traits": [
    "dry-wit",
    "risk-averse"
  ],
  "morale": 72,
  "loyalty": 58,
  "health": 100,
  "roles": [
    "merchant",
    "diplomat"
  ],
  "relationships": [],
  "personalMissionId": null
}
```

### 20.5 Mission
```
{
  "id": "mission.paper-comet",
  "schemaVersion": 1,
  "label": "The Paper Comet",
  "mode": "enhanced-2026",
  "eligibility": {
    "destinationTags": [
      "bureaucratic",
      "station"
    ],
    "minReputation": -20
  },
  "stages": [
    {
      "id": "offer",
      "type": "choice",
      "dialogueId": "dlg.paper.offer",
      "choices": [
        {
          "id": "accept",
          "next": "deliver"
        },
        {
          "id": "decline",
          "end": "declined"
        }
      ]
    },
    {
      "id": "deliver",
      "type": "travel",
      "bindLocation": {
        "tags": [
          "industrial"
        ]
      },
      "deadlineDays": 8,
      "next": "reward"
    }
  ],
  "rewards": {
    "credits": 4200,
    "reputation": 3
  }
}
```

### 20.6 Encounter
```
{
  "id": "encounter.customs-sweep",
  "schemaVersion": 1,
  "class": "police",
  "weight": 10,
  "conditions": {
    "cargoLaw": [
      "illegal",
      "permit_required"
    ],
    "routeTags": [
      "patrolled"
    ]
  },
  "presentation": {
    "dialogueId": "dlg.customs.hail",
    "artId": "art.encounter.customs"
  },
  "actions": [
    "submit_scan",
    "bribe",
    "forge",
    "flee"
  ],
  "outcomes": [
    "clear",
    "fine",
    "seizure",
    "arrest",
    "combat"
  ]
}
```

### 20.7 Campaign save
```
{
  "saveFormatVersion": 3,
  "gameVersion": "1.0.0",
  "contentPackVersion": "core-1",
  "generatorVersion": 2,
  "slot": 1,
  "seed": "ORBIT-TEACUP-42",
  "rngState": "opaque",
  "mode": "enhanced-2026",
  "difficulty": "standard",
  "clock": {
    "day": 37
  },
  "commander": {
    "name": "Rhea Vale",
    "pronouns": "she/her",
    "background": "merchant",
    "reputation": 12,
    "skills": {}
  },
  "galaxy": {
    "shape": "spiral",
    "systemIds": [],
    "routeState": {},
    "wars": []
  },
  "ship": {
    "shipId": "ship.wayfarer",
    "name": "Patient Dividend",
    "rooms": [],
    "cargo": {},
    "crewIds": []
  },
  "contracts": [],
  "missions": [],
  "marketMemory": {},
  "settings": {
    "themeId": "theme.custom.1"
  },
  "migrationHistory": [
    3
  ]
```
### 20.8 Theme
```
{
  "id": "theme.retro-amber",
  "schemaVersion": 1,
  "name": "Retro Amber Terminal",
  "colors": {
    "accent": "#FFB000",
    "background": "#0B0A08",
    "panel": "#17130B",
    "text": "#FFE3A3"
  },
  "fontFamily": "system-ui",
  "fontScale": 1.0,
  "borderStyle": "square",
  "density": "compact",
  "highContrast": false
}
```
### 20.9 Dialogue and description
```
{
  "id": "dlg.customs.hail",
  "schemaVersion": 1,
  "tone": [
    "bureaucratic",
    "dry"
  ],
  "variants": [
    {
      "text": "Customs requests form {formCode}. Naturally, {formCode} was discontinued yesterday.",
      "conditions": {
        "reputationMin": -10
      },
      "weight": 2
    }
  ],
  "variables": {
    "formCode": {
      "source": "content.formCodes"
    }
  },
  "safety": {
    "maxRepeats": 2
  }
}
```
## 21. API Surface
| Method / path | Purpose | Auth |
|---|---|---|
| GET /api/bootstrap.php | Versions, pack manifest, announcements, analytics disclosure | Public |
| GET /data/{pack}/{file}.json | Immutable versioned master data | Public |
| POST /api/analytics.php | Allowlisted anonymous event batch | Public + rate limit |
| POST /admin/login.php | Admin authentication | Public + CSRF/rate limit |
| POST /admin/forgot.php | Issue recovery email without enumeration | Public + rate limit |
| POST /admin/reset.php | Consume reset token | Token + CSRF |
| GET /admin/content.php | Read staging/published entity | Admin |
| PUT /admin/content.php | Validate and stage entity | Admin + CSRF |
| POST /admin/preview.php | Create isolated preview manifest | Admin + CSRF |
| POST /admin/publish.php | Atomic publish with backup | Admin + CSRF |
| POST /admin/import.php | Validate/stage content pack | Admin + CSRF |
| GET /admin/export.php | Export selected pack | Admin |

**`GM-API-005` [SHARED | Must | Test]** Public data URLs shall be immutable by version and carry cache validators.
**`GM-API-006` [SHARED | Must | Test]** State-changing admin endpoints shall reject GET and require same-origin requests.
**`GM-API-007` [SHARED | Must | Test]** Analytics failures shall never block or corrupt gameplay.

## 22. Quality Attributes

**`GM-NFR-006` [SHARED | Should | Analysis]** Core interaction feedback should appear within 100 ms on a mid-range supported device; ordinary view transitions within 250 ms.
**`GM-NFR-007` [SHARED | Should | Analysis]** A 100-system generation should complete within 2 seconds on a mid-range desktop and 5 seconds on a supported phone.
**`GM-NFR-008` [SHARED | Should | Analysis]** Autosave should complete within 500 ms and avoid blocking animation or input longer than one frame where feasible.
**`GM-NFR-009` [SHARED | Must | Test]** The client shall recover from a failed autosave by preserving the last valid slot and clearly notifying the player.
**`GM-NFR-010` [SHARED | Must | Test]** The last two major versions of Chrome, Edge, Firefox, and Safari shall be supported; mobile support includes current Safari iOS and Chrome Android.
**`GM-NFR-011` [SHARED | Should | Test]** All game rules and content shall be locale-ready even if English is the first language.
**`GM-NFR-012` [SHARED | Must | Test]** The codebase shall run without a front-end build framework; optional development tooling shall not be required at runtime.

## 23. Development Roadmap
| Phase | Playable milestone | Primary included scope |
|---|---|---|
| 0 — Foundation | Bootable shell + validated data | SPA modules, PHP bootstrap, JSON schemas, seeded RNG, responsive shell, test harness
| 1 — First Playable | Complete trade-retire loop | Exact agreed scope listed below
| 2 — Legacy Systems | Playable Legacy Mode | More ships/equipment, encounters, police/pirates/traders, banking, insurance, loans, reputation, missions
| 3 — People & Transport | Playable carrier career | Crew, roles, personalities, rooms, passengers/colonists/refugees/prisoners, life support
| 4 — Tactical Conflict | Playable combat career | Range-band combat, damage, repair, boarding, defeat/recovery
| 5 — Enhanced World | Enhanced-2026 preset | Wars, expanded missions/events, illustrations/portraits, ship visual variation
| 6 — Admin & Release | Operable production release | Admin portal, recovery, content pipeline, analytics/privacy, hardening, accessibility and compatibility

### 23.1 Phase 1 first playable — exact agreed scope
- Commander creation.
- Seeded 100-system galaxy.
- Three galaxy shapes initially (select the first three implementation candidates from the approved five; all five remain launch scope).
- Twelve commodities.
- Planet markets.
- Fuel and travel.
- Basic random events.
- One starter ship.
- Buying and selling.
- Save, load, export, and import.
- Desktop responsive interface.
- Basic themes.
- Retirement and score summary.

*Deliberately excluded from Phase 1*: combat, crew, missions, colonists, ship upgrades, wars, and advanced encounters.

**`GM-TEST-003`  [SHARED | Must | Test]** Each phase shall end with a user-playable build and a documented acceptance report.

## 24. Acceptance Criteria and Test Strategy
### 24. Acceptance Criteria and Test Strategy
| ID | Acceptance criterion |
|---|---|
| AC-01 | Same seed/settings/content versions produce identical 100-system IDs, coordinates, routes, markets, and starting state. |
| AC-02 | All generated galaxies satisfy connectivity and functional-location quotas for each of the three initial shapes. |
| AC-03 | Player can create a commander, buy cargo, travel, sell cargo, refuel, save, reload, export, import, and retire. |
| AC-04 | Bulk trades respect funds, cargo, stock, integer prices, and supply-driven monotonic movement. |
| AC-05 | All major state changes autosave; forced reload restores the last completed transition. |
| AC-06 | Exactly three slots are available; import never overwrites without confirmation. |
| AC-07 | Desktop UI remains usable at target widths and keyboard-only; portrait warning is non-blocking. |
| AC-08 | Three basic themes render readable controls; text scaling and high contrast cause no clipping. |
| AC-09 | Disconnected gameplay continues after boot; refresh while offline shows an honest reconnect message. |
| AC-10 | Retirement produces score, statistics, local record, history export, and humorous summary. |

### 24.2 Test layers
| Layer | Coverage
|---|---|
| Unit | RNG, formulas, clamps, law, price curves, capacity, migrations, crypto envelope parsing |
| Property-based | Seed determinism, graph connectivity, invariants, economy bounds, serialization round trips |
| Integration | Travel tick, transaction/autosave, mission binding, combat resolution, import/migration |
| Contract/schema | Every JSON pack/entity, API request/response, content cross-reference |
| End-to-end | New game through retirement; admin stage/preview/publish/rollback; forgot password |
| Visual/responsive | Desktop panels, phone swipes, portrait, themes, scaling, overflow, combat replacement |
| Accessibility | Keyboard, focus, names, contrast, non-colour cues, announcements, zoom/reflow |
| Security/privacy | CSRF, session, reset tokens, CSP, injection, upload limits, logs, analytics allowlist |
| Compatibility | Browser/device matrix, localStorage quotas, download/upload behavior |
| Content | Originality, tone, grammar, variable combinations, missing art/text, repetition |

<![endif]-->

### 24.3 Release evidence

**`GM-TEST-004` [SHARED | Must | Test]** Every Must requirement shall map to at least one automated test or a recorded inspection/demonstration.
**`GM-TEST-005` [SHARED | Must | Test]** Seed regression fixtures shall be versioned; intended generator changes shall increment generatorVersion.
**`GM-TEST-006` [SHARED | Must | Test]** Save migration fixtures shall cover every supported saveFormatVersion to the current version.
**`GM-TEST-007` [SHARED | Must | Test]** Content publication shall run schema, cross-reference, duplicate-ID, missing-string, and unsafe-markup checks.
**`GM-TEST-008` [SHARED | Must | Test]** Accessibility and responsive layout shall be manually inspected at milestone gates in addition to automation.

## 25. Traceability and AI-Assisted Coding Rules

A work item or AI prompt should name the target requirement IDs, affected modules, input/output schemas, invariants, tests, and out-of-scope behavior. Generated code is reviewed as untrusted contribution: no silent dependency additions, network calls, analytics fields, schema changes, or weakening of security controls.

**`GM-NFR-013` [SHARED | Must | Test]** Every gameplay change shall identify its deterministic inputs and state mutations.
**`GM-TEST-009` [SHARED | Should | Test]** Pull requests or change records shall cite affected requirement IDs and include updated tests.
**`GM-SEC-010` [SHARED | Must | Test]** AI-generated content or code shall not introduce copied protected source-game text, names, art, UI, or code.

### 25.1 Definition of done
- Requirement and acceptance mapping updated.
- Data/schema migrations considered and fixtures added where needed.
- Deterministic behavior preserved or versions deliberately incremented.
- Keyboard, responsive, theme, and privacy effects reviewed.
- No new analytics fields without disclosure update.
- Content is original and passes humour/repetition review.
- Playable build and rollback path demonstrated.

## 26. Open Design Questions Register
| ID | Question / decision needed | Due | 
|---|---|---|
| ODQ-001 | Exact government catalogue and each law/economy modifier. | Before Phase 2 | 
| ODQ-002 | Final commodity base prices, tech gates, production, and elasticity coefficients. | Phase 1 tuning | 
| ODQ-003 | Which three of Circular/Spiral/Twin Spiral/Clustered/Ring ship in Phase 1. | Phase 0 | 
| ODQ-004 | Final galaxy distance unit, ship fuel capacities, route fuel/time discount. | Phase 1 | 
| ODQ-005 | Six commander names, portraits, biographies, bonuses, and exact starting reputations. | Phase 1
| ODQ-006 | Starter ship statistics and full expanded ship roster. | Phase 1 / Phase 2 | 
| ODQ-007 | Bank, loan, insurance, repair, and trade-in formulas. | Phase 2 | 
| ODQ-008 | Mission catalogue, prerequisites, rewards, and retirement eligibility. | Phase 2 | 
| ODQ-009 | Crew skill range, recruitment, wages, loyalty/betrayal cadence, and death safeguards. | Phase 3 | 
| ODQ-010 | Contract deadlines: required or category-specific; final provision units and cryo balance. | Phase 3 | 
| ODQ-011 | Combat action economy, weapon roster, status effects, AI, surrender, boarding detail. | Phase 4 | 
| ODQ-012 | Commander recovery possibilities by difficulty and opponent; exact permadeath warnings. | Phase 4 | 
| ODQ-013 | War actors, duration, ownership transition, tech change, and narrative presentation. | Phase 5 | 
| ODQ-014 | Formal analytics consent model and retention period for target jurisdictions/host. | Before production | 
| ODQ-015 | Admin email delivery provider/configuration and backup retention beyond minimum. | Phase 6 | 
| ODQ-016 | Asset budget for 1,000 location illustrations and visible equipment changes. | Phase 5 | 
| ODQ-017 | Supported localization languages after English and typography implications. | Future | 
| ODQ-018 | Whether later releases become installable/offline-capable PWAs. | Future Candidate | 
| ODQ-019 | Colony growth from delivered colonists and persistent multi-location system gameplay. | Future Candidate | 

## Appendix A. Consolidated Requirement Index
| Family | Count | Purpose |
|---|---|---|
| GM-PRD | 9 | Product | 
| GM-FR | 6 | Functional | 
| GM-NFR | 13 | Non-functional | 
| GM-UI | 10 | Interface | 
| GM-DATA | 6 | Data | 
| GM-API | 7 | PHP/API | 
| GM-GAME | 56 | Game-system | 
| GM-ACC | 6 | Accessibility | 
| GM-SEC | 10 | Security/privacy | 
| GM-TEST | 9 | Testing/acceptance | 

Requirement counts are a baseline, not a completeness substitute. New requirements append within their family; identifiers are never renumbered after implementation begins.

## Appendix B. Reference and Originality Note

The design baseline is the Android application identified by the stakeholder as *Space Trader v1.3.5* (*com.brucelet.spacetrader*), itself described publicly as a port of the Palm OS game. Public historical documentation confirms the characteristic loop of trading, skills, travel encounters, ships/equipment, police/pirate/trader interactions, special events, fuel range, insurance, loans, and retirement. This specification does not import original code or protected expression. Any source inspection later used for balance research must be license-reviewed and treated as reference evidence, not as a code or content library.

Recommended research record: preserve the reference version, observed behavior, confidence, and Galactic Merchant design decision for every tuned mechanic. Where behavior cannot be confirmed, the explicit stakeholder rule is to choose the most balanced equivalent.

## Appendix C. Future Candidates and Won’t-Have Summary
| Status | Items |
| --- | --- | 
| Won’t Have This Release | Multiplayer; accounts/cloud saves; native apps; subscriptions/ads; background music; logged-out progress; walkable interiors; colony-growth simulation; dedicated reduced-motion setting. | 
| Future Candidate | Colony growth, deeper multi-location visits, installable/offline PWA, additional languages, expanded asset coverage, further galaxy shapes/configurations. | 