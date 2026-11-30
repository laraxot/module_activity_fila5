---
<<<<<<< HEAD
title: "LLM Wiki (module)"
qmd: "activity wiki readme md"
type: note
tags: [documentation]
---

# LLM Wiki (module)

This folder is the module's LLM wiki (docs/wiki). Use it to store synthesized, curated docs optimized for LLM ingestion.

Structure:
- raw/: original source docs
- wiki/: distilled summaries and canonical pages for LLM
- archived/: historical/obsolete docs
=======
qmd: "activity wiki readme md"
title: Readme
module: Activity
---

# Wiki del modulo Activity

[![Module](https://img.shields.io/badge/Module-LLM Wiki (module)-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)

> **Core module for the FixCity Platform.**
>>>>>>> laraxot/dev

## Perché esiste

Core module for the FixCity Platform.

## Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

## Documentazione

| Lingua | Link |
|--------|------|
<<<<<<< HEAD
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](./docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](./docs/) |

---

**Modulo** `Activity` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5

---

<!-- merged from README.md -->

# Wiki del modulo Activity

Pagine brevi e riusabili (concetti, regole, memorie) che completano le story. Misurato il 2026-10-14: 118 file `.md`, di cui 39 nella radice di `wiki/`.
=======
| 🇮🇹 Presentazione | [../README.md](../README.md) |
| 📚 Wiki tecnica | [index.md](./index.md) |

---

Pagine brevi e riusabili (concetti, regole, memorie) che completano le story. Misurato il 2026-11-25: 19 file `.md`, di cui 6 nella radice di `wiki/`.
>>>>>>> laraxot/dev

## Da dove partire

- [index.md](./index.md): indice della wiki (catalogo fermo al 2026-06-10, vedi il suo piede di pagina).
- [log.md](./log.md): registro datato di cio' che e' cambiato nel modulo e nei suoi docs.
<<<<<<< HEAD
- Identita' e contenuto reale del modulo: [../README.md](../README.md). Indice operativo di tutta la cartella docs: [../00-index.md](../00-index.md).
- `00-index.md`, `00-index.md`, `00-index-documentation.md`, `index.md` di questa cartella sono copie marcate `stale`: non vanno aggiornate.
=======
- Identita' e contenuto reale del modulo: [../README.md](../README.md). Indice operativo di tutta la cartella docs: [../index.md](../index.md).
>>>>>>> laraxot/dev

## Sottocartelle con pagine

| Cartella | File | Indice |
|---|---|---|
<<<<<<< HEAD
| `concepts/` | 37 | [concepts/index.md](./concepts/index.md) |
| `testing/` | 11 | nessuno |
<<<<<<< HEAD
=======
<<<<<<< HEAD
| `rules/` | 4 | [rules/index.md](./rules/index.md) |
| `memories/` | 4 | [memories/index.md](./memories/index.md) |
| `skills/` | 2 | [skills/index.md](./skills/index.md) |
=======
>>>>>>> laraxot/dev
<<<<<<< .merge_file_7d0skJ
| `rules/` | 4 | [rules/INDEX.md](./rules/INDEX.md) |
| `memories/` | 4 | [memories/INDEX.md](./memories/INDEX.md) |
| `skills/` | 2 | [skills/INDEX.md](skills/index.md) |
=======
| `rules/` | 4 | [rules/index.md](./rules/index.md) |
| `memories/` | 4 | [memories/index.md](./memories/index.md) |
| `skills/` | 2 | [skills/index.md](./skills/index.md) |
>>>>>>> .merge_file_dyXPoM
<<<<<<< HEAD
=======
>>>>>>> laraxot/dev
>>>>>>> laraxot/dev
| `howto/`, `_templates/` | 3 ciascuna | nessuno |
| `troubleshooting/`, `integrations/`, `features/`, `commands/`, `analysis/` | 2 ciascuna | nessuno |
| `sources/`, `product/`, `patterns/`, `overviews/`, `how-to/` | 1 ciascuna | nessuno |

Cartelle previste dal modello ma senza alcun `.md`: `decisions/`, `entities/`, `glossary/`, `comparisons/`, `queries/`, `reference/`, `summaries/`, `lint/`, `index/`. Le decisioni del modulo stanno in [../decision-log.md](../decision-log.md).
=======
| `concepts/` | 2 | [concepts/index.md](./concepts/index.md) |
| `rules/` | 1 | [rules/index.md](./rules/index.md) |
| `memories/` | 3 | [memories/index.md](./memories/index.md) |
| `skills/` | 1 | [skills/index.md](./skills/index.md) |
| `commands/` | 1 | [commands/index.md](./commands/index.md) |
| `_templates/` | 3 | nessuno |
| `troubleshooting/` | 2 | nessuno |

Cartelle previste dal modello ma senza alcun `.md`: `decisions/`, `entities/`, `glossary/`, `comparisons/`, `queries/`, `reference/`, `summaries/`, `lint/`, `index/`. Le decisioni del modulo stanno in [../adr/README.md](../adr/README.md).
>>>>>>> laraxot/dev

## Come cercare

```bash
qmd search "Activity <argomento>" --limit 5
```

<<<<<<< HEAD
<<<<<<< HEAD
I documenti sorgente grezzi stanno in `../raw/` (immutabile). Prima di creare una pagina nuova controllare [index.md](./index.md) e le pagine di `concepts/` per non duplicarla.
=======
<<<<<<< HEAD
<<<<<<< .merge_file_qXvYB0
I documenti sorgente grezzi stanno in `../raw/` (immutabile). Prima di creare una pagina nuova controllare [INDEX.md](./INDEX.md) e le pagine di `concepts/` per non duplicarla.
=======
I documenti sorgente grezzi stanno in `../raw/` (immutabile). Prima di creare una pagina nuova controllare [index.md](./index.md) e le pagine di `concepts/` per non duplicarla.
>>>>>>> .merge_file_21hkMH
=======
I documenti sorgente grezzi stanno in `../raw/` (immutabile). Prima di creare una pagina nuova controllare [index.md](./index.md) e le pagine di `concepts/` per non duplicarla.
>>>>>>> laraxot/dev
>>>>>>> laraxot/dev
=======
Prima di creare una pagina nuova controllare [index.md](./index.md) e le pagine di `concepts/` per non duplicarla. (La cartella `topics/` con i digest automatici QMD e' stata rimossa: contenuti obsoleti, recuperabili da git.)

---

**Modulo** `Activity` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5
>>>>>>> laraxot/dev
