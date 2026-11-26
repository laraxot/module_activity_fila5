---
title: "Activity"
type: module-readme
status: active
created: 2026-12-05
updated: 2026-12-05
tags: [activity, audit, event-sourcing, laravel-module]
---

<div align="center">

# Activity

**Audit trail e event sourcing per applicazioni Laravel**

[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4.svg)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20.svg)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-5.x-FFAB00.svg)](https://filamentphp.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

<img src="https://raw.githubusercontent.com/laraxot/module_activity_fila5/dev/docs/manuals/assets/activity-admin-dashboard.webp" alt="Dashboard del pannello Activity" width="880">

</div>

Modulo Laravel per il **tracciamento delle attività degli utenti** e la gestione di un audit trail: logging delle azioni, store eventi CQRS e visualizzazione in pannello Filament.

È un package standalone: l'applicazione ospite decide branding, ruoli, permessi e configurazione. Il modulo dichiara le proprie dipendenze in `module.json` (`Xot`, `User`).

## Cosa fa

- **Audit trail** delle azioni utente tramite `spatie/laravel-activitylog`
- **Event sourcing / CQRS event store** tramite `spatie/laravel-event-sourcing`
- **Pannello Filament** con dashboard, elenco attività, eventi memorizzati, snapshot e impostazioni
- **Visualizzatore dei log** con un unico risolutore di percorsi (vedi `docs/adr/`)
- **Manuale utente** del pannello con screenshot in `docs/manuals/`
- Logica di dominio nelle Action (`app/Actions/`) secondo la convenzione del progetto

## Documentazione

| Risorsa | Link |
|---|---|
| Indice della documentazione | [docs/index.md](docs/index.md) |
| Panoramica del modulo | [docs/README.md](docs/README.md) |
| Manuale utente | [docs/manuals/manuale-utente.md](docs/manuals/manuale-utente.md) |
| Decisioni architetturali (ADR) | [docs/adr/](docs/adr/) |
| Contratti delle Action | [docs/contracts/](docs/contracts/) |
| Changelog | [CHANGELOG.md](CHANGELOG.md) |
| Leggi del repository | [.github/README.md](.github/README.md) |

## Sviluppo

- Branch di lavoro: `dev` (mai creare branch aggiuntivi)
- Stack: PHP ^8.3, Laravel 13, Filament 5, Pest per i test
- PHPStan con la configurazione dell'applicazione ospite; i test girano nel contesto Laravel host
- Documentazione in `docs/`: massimo 100 file `.md`, nomi in kebab-case senza date nel filename

## Contribuire

1. Apri una issue su [GitHub](https://github.com/laraxot/module_activity_fila5/issues) per proporre modifiche
2. Commit con [Conventional Commits](https://www.conventionalcommits.org/) citando l'issue: `docs(readme): ... (#N)`
3. I test vengono eseguiti nell'applicazione Laravel ospite (`vendor/bin/pest Modules/Activity`)
4. Le decisioni architetturali vanno registrate in `docs/adr/`; i contratti delle Action in `docs/contracts/`

---

**Modulo** `activity` · **Laraxot ecosystem** · MIT
