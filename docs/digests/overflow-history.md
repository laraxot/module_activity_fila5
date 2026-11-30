---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 22 file oltre target 100.

### `architecture.md` — Architecture Documentation


> Nota 2026-10-14 (docs-audit): il diagramma elenca Repositories, Services, Commands e Projections che non esistono in `app/` (cartelle reali: Actions, Adapters, Console, Contracts, Datas, Enums, Events, Exceptions, Filament, Http, Listeners, Models, Providers, Traits, View; `Support` assente, riverificato 2026-10-23). Il modulo non ha un layer Services (regola no-services). Fonte corretta: [README.md](./README.md) e [wiki/concepts/queueable-action-execute-entrypoint.md](./wiki/concepts/queueable-action-execute-entrypoint.md). Contenuto non riscritto, verificare prima di usarlo.

# Architecture Documentation
## Activity Module Architecture

### System Overview

The Activity module provides a comprehensive activity logging and event sourcing system for the Laraxot ecosystem. This document 

### `best-practices.md` — best-practices

See canonical documentation: ../../../Themes/docs/shared-components/BEST_PRACTICES.md

### `bmad/advanced-event-sourcing-patterns-1.md` — Advanced Event Sourcing Patterns for Healthcare Applications


# Advanced Event Sourcing Patterns for Healthcare Applications

## Table of Contents
- [Introduction](#introduction)
- [Core Concepts](#core-concepts)
- [Implementation in Healthcare](#implementation-in-healthcare)
- [Practical Examples](#practical-examples)
- [Performance Considerations](#performance-considerations)
- [Best Practices](#best-practices)
- [Real-world Use Cases](#real-world-use-cases)

## Introduction

Event Sourcing is particularly valuable in healthcare applications like `<nome progetto>` where data integrity, audit trails, and historical tracking are crucial. This document expands on the basic concepts with advanced patterns and practical implementations.

## Core Concepts

### 1. Event Sourcing Fundamentals
- **Events as Source of Truth**: Store all state changes as imm

### `bmad/architecture.md` — Activity — architettura BMAD


---
title: "Activity — architettura BMAD"
type: concept
tags: [architecture, activity, audit, log, event-sourcing, spatie]
created: 2026-09-28
updated: 2026-11-16
qmd: "Activity architettura moduli Spatie activity event sourcing log viewer contratti modelli"
related:
  - ./architecture/module-boundary.md
  - ./architecture/module-map.md
  - ./brainstorming.md
  - ./epics/module-roadmap.md
  - ./README.md
issues: []
discussions: []
---

# Activity — architettura BMAD


### `bmad/audit.md` — Audit BMAD — Activity


# Audit BMAD — Activity

SSoT dettagliata (inventario, evidenze `path:line`, non-finding): [audits/activity-audit.md](./audits/activity-audit.md).

**Scopo in una frase:** Activity risponde a "chi ha cambiato cosa, quando e com'era prima" — in una PA è un obbligo ([purpose.md](./purpose.md)).

## Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` / test PHP / file `*Test.php` | 92 / 152 / 100 |
| Resource / Actions / Services / Widget | 3 / 30 / 0 / 0 |
| Policy `return true` (solo `before()`) | 2 |
| Marker conflitto / `RefreshDatabase` | 0 / 0 |
| Test file vuoti / punti di skip | 8 / 19 |

## Finding principali

| # | Sev | Finding |

### `bmad/audits/activity-audit.md` — Audit approfondito — Activity


# Audit approfondito — Activity

## Metodo

Source-first, 2026-11-16: inventario filesystem, `rg -n` con `path:line`, lettura dei file
critici (listener, policy, Resource, Action di logging), `git log` sui test svuotati,
PHPStan sul modulo, Pest sullo scratch DB del repo. La documentazione è stata trattata come
ipotesi e verificata sul codice. Nessuna UI o screenshot inventati.

Limiti dichiarati: nessun test runtime del pannello Filament (nessun `Livewire::test` nel
modulo, vedi P1-5); l'esito Pest è nella sezione [Gate](#gate).

## Scopo (perché esiste)

Activity risponde a "chi ha cambiato cosa, quando e com'era prima". In una PA è un obbligo
di accountability, non una curiosità. Vedi [purpose.md](../purpose.md). Conseguenza
progettuale che l'audit usa come criterio: **il registro deve

### `bmad/brainstorming.md` — Activity — brainstorming BMAD


---
title: "Activity — brainstorming BMAD"
type: concept
tags: [brainstorming, activity, decisioni, debito-tecnico, event-sourcing]
created: 2026-09-28
updated: 2026-11-16
qmd: "Activity brainstorming decisioni aperte event sourcing audit log debito migrazioni"
related:
  - ./brainstorming/module-opportunities.md
  - ./architecture/module-map.md
  - ../architecture.md
  - ./epics/module-roadmap.md
issues: []
discussions: []
---

# Activity — brainstorming BMAD

> **SUMMARY**: decisioni prese (con l'evidenza nel codice), problemi aperti

### `bmad/piano-miglioramento.md` — Piano di miglioramento — Activity


# Piano di miglioramento — Activity

Derivato dall'[audit](./audits/activity-audit.md).

## P0

1. Bonificare marker/conflict se presenti (ora: 0).
2. Chiudere policy troppo permissive (`return true` ≈ 2) con matrice ruolo×ability.
3. Blocchi sicurezza runtime (auth panel, mass assignment, export) con test negativi.

## P1

1. Portare Services (0) ad Actions Queueable dove applicabile.
2. Alzare copertura test (attuale 152 test / 92 app PHP).
3. Allineare Filament (resources=3) a XotBase* e traduzioni Lang.
4. Spezzare dipendenze inverse verso verticali peer se rilevate con `rg`.

## P2


### `documentation-archive-1.md` — documentation-archive-1



### `dry-kiss-analysis.md` — DRY & KISS Analysis - Modulo Activity

# DRY & KISS Analysis - Modulo Activity

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 97%
**KISS Score:** ✅ 94%

## ✅ Stato Attuale

### BaseModel Ottimo
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'activity';

    protected function casts(): array {
        return array_merge(parent::casts(), [
            // Module-specific casts only (attualmente nessuno)
        ]);
    }
}

### `errori-migrazione-activity-table-lezioni.md` — Lezioni Apprese: Errori Migrazione Activity Table


# Lezioni Apprese: Errori Migrazione Activity Table

## Caso Studio: Errore Critico nella Modifica Migrazione Activity

### 🚨 **ERRORE COMMESSO**
Ho creato una **NUOVA** migrazione `2025_08_22_140500_update_activity_table_causer_nullable.php` per modificare la tabella `activity_log`, violando le regole fondamentali Laraxot.

### ✅ **APPROCCIO CORRETTO APPRESO**
Per modificare una tabella esistente:
1. **MODIFICARE** direttamente la migrazione originale `2023_03_31_103351_create_activity_table.php`
2. **AGGIORNARE** il timestamp nel nome file (es. `2024_01_15_103351_create_activity_table.php`)
3. **NON creare** mai nuove migrazioni separate per modifiche

## 🧠 **PRINCIPI ARCHITETTURALI COMPRESI**

### 1. Single Source of Truth
**Principio**: Una tabella = Una migrazione
**Motivazione**: 
*

### `event-sourcing-introduction.md` — Event Sourcing in `saluteora`


# Event Sourcing in `saluteora`

## Introduction to Event Sourcing
Event Sourcing is an architectural pattern where application state is derived from a sequence of events. Instead of storing the current state in a database, the application stores all events that led to the current state. This approach is particularly beneficial in a healthcare context like `saluteora` for tracking patient activities, medical records, and system interactions with full auditability.

### Key Concepts
- **Events**: Discrete actions or changes in the system (e.g., `PatientRegistered`, `AppointmentScheduled`).
- **Event Store**: A database or log where all events are stored in sequence.
- **Aggregates**: Domain objects that handle commands and produce events (e.g., a `Patient` aggregate).
- **Projectors**: Com

### `index-generated.md` — Activity Module Documentation Index

# Activity Module Documentation Index

**Stats**: 698 files | 20 categories | Last update: 2026-07-28 10:45

## Quick Navigation

- [Root Documentation](.) | [Wiki](wiki/) | [Architecture](architecture/) | [Use Cases](use_cases/) | [Tasks](tasks/)
- [Roadmap](roadmap/) | [Development](development/) | [Schema](schema/) | [Testing](testing/)

## Documentation by Category

### Root (292 files)

Strategic, foundational, and consolidated documentation at module level:

**Core Documentation** (Key files)
  - [architecture.md](architecture.md): System architecture and design patterns
  - [API.md](api.md): API reference and endpoints
  - [database-schema.md](database-schema.md): Database schema definitions
  - [quick-start.md](quick-start.md): Quick start guide

### `phpstan-analysis-archive-1.md` — PHPStan Analysis - Activity Module - November 2025


# PHPStan Analysis - Activity Module - November 2025

## Risultato Analisi

**Data Analisi:** 24 Novembre 2025
**PHPStan Level:** 10 (Massimo)
**File Analizzati:** 106
**Errori Trovati:** 0 ✅

## Status

✅ **MODULO COMPLETAMENTE CONFORME**

Il modulo Activity è completamente conforme all'analisi PHPStan livello 10, dimostrando:

- ✅ Type hints rigorosi implementati
- ✅ Gestione corretta dei valori null
- ✅ Definizioni corrette delle strutture array
- ✅ Compatibilità Filament 4.x

### `product-roadmap.md` — product-roadmap



---

*Last Updated: March 12, 2026*

### `product-strategy.md` — Activity Module - Product Strategy# Activity - Product Strategy

# Activity Module - Product Strategy# Activity - Product Strategy

**Module:** Activity  
**Version:** 1.0.0  
**Last Updated:** March 12, 2026  
**Owner:** Product Team

---

## Executive Summary

The Activity module provides essential activity tracking and audit trail capabilities across the platform. This strategy document outlines our approach to building a best-in-class activity system that serves both operational and compliance needs.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |

### `prompts/01.md` — Prompt 01 — Folio non va in `ActivityServiceProvider`


# Prompt 01 — Folio non va in `ActivityServiceProvider`

## Cosa è sbagliato

```php
Folio::path(module_path($this->name, 'resources/views/pages'))
    ->middleware(['*' => ['web']]);
```

nel provider Activity (anche dentro `booted()`).

## Perché / senso

1. **Owner**: solo `Cms\FolioVoltServiceProvider` (mai `App\Providers\FolioServiceProvider`, mai mount nel provider Activity).
2. **DRY**: altrimenti ogni modulo ripete lo stesso mount.
3. **Catch-all**: la prima registrazione Folio vince; un mount locale può interferire con Filament/tema.
4. Activity resta owner di **config/comportamento**, non del router globale.

## Verifica

### `quality-status.md` — Activity Module - Quality Status (November 2025)


# Activity Module - Quality Status (November 2025)

## 🎯 Overview

Modulo completamente compliant con PHPStan livello max (10).

## 📊 Static Analysis Results

### PHPStan Level MAX ✅
```bash
Status: PASSED
Errors: 0
Baseline: Empty (no ignored errors)
```

### PHPMD Analysis ⚠️
```bash
Status: WARNINGS
Primary Issues: StaticAccess (Filament DSL)

### `roadmap-archive-1.md` — 🎯 ACTIVITY MODULE - ROADMAP 2025


# 🎯 ACTIVITY MODULE - ROADMAP 2025

**Modulo**: Activity ([Description])  
**Status**: 0% COMPLETATO  
**Priority**: MEDIUM  
**PHPStan**: 🚧 Level 0 (N/A errori)  
**Filament**: 🚧 4.x Compatibile  

---

## 🎯 MODULE OVERVIEW

Il modulo **Activity** [descrizione del modulo].

### 🏗️ Architettura Modulo
```
Activity Module
├── 🏛️ Core Features
│   ├── [Feature 1]

### `roadmap-miglioramenti.md` — Activity: cosa migliorare (visione, non lamento)

# Activity: cosa migliorare (visione, non lamento)

I numeri misurati (PHPStan, PHPMD, PHPInsights, coverage, casi di test) sono
in [`docs/cosa-migliorare.md`](cosa-migliorare.md), rilevati il 2026-09-01
da un altro agente dopo il ripristino di `vendor/`. Questo documento non li
ripete: li legge, e ci aggiunge quello che un grep sull'anagrafica del
modulo (composer.json, struttura `docs/`) fa emergere e che una tabella di
gate non cattura.

## Il vero bug non è nel codice, è nella cartella docs/

`app/` è pulito: zero `TODO`, zero `FIXME`, zero `dddx(`/`dd(` residui -
coerente col `TODO/FIXME/HACK: 0` già misurato in `cosa-migliorare.md`. Chi
ha scritto la logica di audit-trail e CQRS event sourcing di questo modulo
l'ha scritta bene e l'ha lasciata pulita (PHPMD: solo 2 rilievi su `app/`,

### `roadmap.md` — 🎯 ACTIVITY MODULE - ROADMAP 2025

# 🎯 ACTIVITY MODULE - ROADMAP 2025

**Modulo**: Activity ([Description])  
**Status**: 0% COMPLETATO  
**Priority**: MEDIUM  
**PHPStan**: 🚧 Level 0 (N/A errori)  
**Filament**: 🚧 4.x Compatibile  

---

## 🎯 MODULE OVERVIEW

Il modulo **Activity** [descrizione del modulo].

### 🏗️ Architettura Modulo
```
Activity Module
├── 🏛️ Core Features
│   ├── [Feature 1]
│   ├── [Feature 2]

### `tecnico/laraxot/module-activity.md` — Overview


## Overview
Il modulo Activity fornisce un sistema completo di logging e monitoraggio delle attività nel sistema.

## Funzionalità Principali

### 1. Logging Attività
- Tracciamento automatico delle azioni CRUD
- Log delle modifiche ai modelli
- Registrazione delle attività utente

### 2. Monitoraggio Sistema
- Monitoraggio delle performance
- Tracciamento degli errori
- Statistiche di utilizzo

### 3. Audit Trail
- Cronologia completa delle modifiche
- Chi ha fatto cosa e quando
- Ripristino delle modifiche
