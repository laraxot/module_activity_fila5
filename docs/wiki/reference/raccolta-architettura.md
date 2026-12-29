---
title: "Activity · Architettura"
type: reference
qmd: "Activity Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Activity · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Activity: architettura (diagramma non allineato al codice)](#architecture-8f6366fd8e) · `ARCHITECTURE.md`
- [⚠️ CRITICAL: MAI FARE migrate:refresh/fresh/rollback O --force 🔴🔴](#critical-migration-constraints-dcfdb1b9b3) · `CRITICAL_MIGRATION_CONSTRAINTS.md`
- [Activity Module Database Schema](#database-schema-41ac4d4405) · `DATABASE-SCHEMA.md`
- [Activity — Migrazioni](#migrations-cb9d5b8565) · `MIGRATIONS.md`
- [On-Demand Pattern — Module Activity](#on-demand-pattern-f9bad3ffd7) · `ON-DEMAND-PATTERN.md`
- [Activity Module Patterns](#patterns-33b2d9ba43) · `PATTERNS.md`
- [Accessor Delegation Pattern (SACRO)](#accessor-delegation-pattern-015ad1a796) · `accessor-delegation-pattern.md` · stato draft
- [ListLogActivitiesAction - Documentazione Completa](#list-log-activities-action-6c8a67fd3c) · `actions/list-log-activities-action.md`
- [Actions Convention](#actions-convention-cc2493b974) · `actions-convention.md`
- [Advanced Event Sourcing Patterns for Healthcare Applications](#advanced-event-sourcing-patterns-1-549fc07cc4) · `advanced-event-sourcing-patterns-1.md`
- [Advanced Event Sourcing Patterns for Healthcare Applications](#advanced-event-sourcing-patterns-duplicate-5202ebc159) · `advanced-event-sourcing-patterns-duplicate.md`
- [Advanced Event Sourcing Patterns for Healthcare Applications](#advanced-event-sourcing-patterns-healthcare-applications-d9b759360c) · `advanced-event-sourcing-patterns-healthcare-applications.md`
- [Advanced Event Sourcing Patterns for Healthcare Applications](#advanced-event-sourcing-patterns-7d105d0e06) · `advanced-event-sourcing-patterns.md` · stato draft
- [Advanced Event Sourcing Patterns for Healthcare Applications](#advanced-event-sourcing-patterns-bffce3e2c6) · `advanced_event_sourcing_patterns.md`
- [Anti-Pattern: Environment-Specific Logic in Models](#anti-pattern-model-env-hack-606176d3b6) · `anti-pattern-model-env-hack.md`
- [Anti-Pattern: Redundant Property Override in Extended Models](#anti-pattern-redundant-property-override-3c168bc221) · `anti-pattern-redundant-property-override.md`
- [Activity Module — Database Connection: Pattern Corretto](#dedicated-connection-59823a1dcb) · `architecture/dedicated-connection.md` · stato draft
- [Modulo Activity](#structure-21124eb80b) · `architecture/structure.md` · stato draft
- [Architecture rules (puntatore)](#architecture-rules-0166b43811) · `architecture-rules.md` · stato draft
- [Architecture Documentation](#architecture-4e03c430fc) · `architecture.md` · stato stale
- [BaseModel Activity: Perché $connection = 'activity' e NON null](#basemodel-connection-why-activity-not-null-d0e5a3a403) · `basemodel-connection-why-activity-not-null.md` · stato draft
- [Contracts Naming & Placement](#contracts-naming-8570a3aea6) · `contracts-naming.md`
- [Data Models](#data-models-597474d653) · `data-models.md`
- [Migrazioni del modulo Activity](#migrations-9e8d56dc1b) · `database/migrations.md`
- [Regola: Connessioni Database - Modulo Activity](#database-connections-2314aebb91) · `database-connections.md`
- [Fix: subject_id e causer_id devono supportare UUID](#subject-id-causer-id-uuid-migration-fix-d6a03777a1) · `errori/subject-id-causer-id-uuid-migration-fix.md` · stato draft
- [JpGraph Class Reference - Analisi Completta 2024](#jpgraph-class-reference-comprehensive-analysis-45639cae85) · `jpgraph-class-reference-comprehensive-analysis.md`
- [Migration Spatie Activity Log Integration](#migration-spatie-integration-881f39e36c) · `migration-spatie-integration.md` · stato draft
- [Activity Module - Model Classification](#model-classification-7fb745de86) · `model-classification.md`
- [Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, , Xot](#modelli-factory-seeder-analisi-1-317410cd0f) · `modelli-factory-seeder-analisi-1.md`
- [Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, SaluteMo, Xot=======](#modelli-factory-seeder-analisi-b248e73702) · `modelli-factory-seeder-analisi.md`
- [Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, SaluteMo, Xot](#modelli-factory-seeder-analisi-c46c4fa77f) · `modelli_factory_seeder_analisi.md`
- [Models Analysis - Activity Module](#models-analysis-fc6afa5bd5) · `models-analysis.md`
- [Analisi Modelli, Factory e Seeder - Modulo Activity](#models-factory-seeder-analysis-54cbe33bc4) · `models-factory-seeder-analysis.md`
- [NestedSet Migration Best Practices - Activity Module](#nestedset-migration-best-practices-fa92d045a3) · `nestedset-migration-best-practices.md` · stato draft
- [On-Demand Pattern — Module **Activity**](#on-demand-pattern-1df90351a0) · `on-demand-pattern.md` · stato draft
- [Queueable Actions — Activity Module Doctrine](#queueable-actions-c2ff2aa791) · `queueable-actions.md` · stato draft
- [Karpathy LLM Wiki Pattern](#karpathy-llm-wiki-pattern-0d745c535b) · `raw/articles/karpathy-llm-wiki-pattern.md`
- [Migration: Support → Actions](#support-to-actions-migration-4c45c2463c) · `support-to-actions-migration.md`
- [Activity Module - Third-Party Model Patterns](#third-party-model-patterns-87f4543169) · `third-party-model-patterns.md`
- [Architettura Bank (Event Sourcing)](#02-architettura-5e9b8e1c6b) · `use_cases/bank/02-architettura.md`
- [Architettura di Larabank con Event Sourcing](#architecture-ec98f1268f) · `use_cases/bank/architecture.md` · stato draft
- [Architettura Bank (Event Sourcing)](#architettura-a23c8d62f5) · `use_cases/bank/architettura.md` · stato draft
- [Modello di Dominio - Use Case Bancario](#domain-model-a8e064d37e) · `use_cases/bank/domain-model.md`
- [Architettura di un  nome progetto ion Market](#02-architettura-efc0740a58) · `use_cases/prediction_market/02-architettura.md`
- [Architettura a Moduli vs Domain per  nome progetto ion Market](#11-architettura-moduli-vs-domain-0d34436f46) · `use_cases/prediction_market/11-architettura-moduli-vs-domain.md`
- [🏗️ Architettura del Modulo ion Market](#architecture-dcb2321b94) · `use_cases/prediction_market/architecture.md` · stato draft
- [Architettura a Moduli vs Domain per  nome progetto ion Market](#architettura-moduli-vs-domain-f89dcf455d) · `use_cases/prediction_market/architettura-moduli-vs-domain.md`
- [Architettura di un ion Market](#architettura-fea48e8503) · `use_cases/prediction_market/architettura.md` · stato draft
- [Modello di Dominio -  nome progetto ion Market](#domain-model-9fd7dd36fb) · `use_cases/prediction_market/domain-model.md`
- [Architettura di uno Shop Event Sourced](#02-architettura-c0afb29cdf) · `use_cases/shop/02-architettura.md`
- [Architettura del Carrello della Spesa](#architecture-54a287dd1b) · `use_cases/shop/architecture.md`
- [Architettura di uno Shop Event Sourced](#architettura-bb108d24f0) · `use_cases/shop/architettura.md` · stato draft
- [Actions convention](#actions-convention-0cfc474190) · `wiki/concepts/actions-convention.md`
- [activity_log — una migrazione per modello](#activity-log-single-migration-contract-ceb0a9a447) · `wiki/concepts/activity-log-single-migration-contract.md`
- [Activity Migration Ownership](#activity-migration-ownership-94aad52f3b) · `wiki/concepts/activity-migration-ownership.md`
- [Anti-Pattern: Environment-Specific Logic in Models](#anti-pattern-model-env-hack-5d1b074285) · `wiki/concepts/anti-pattern-model-env-hack.md` · stato superseded
- [Anti pattern redundant property override](#anti-pattern-redundant-property-override-1b838f6d8d) · `wiki/concepts/anti-pattern-redundant-property-override.md`
- [Event sourcing patterns](#event-sourcing-patterns-8c7b7fb055) · `wiki/concepts/event-sourcing-patterns.md`
- [Regola: 1 Modello = 1 Migration + 1 Seeder — Modulo Activity](#model-migration-seeder-rule-d3e2ee0c7c) · `wiki/concepts/model-migration-seeder-rule.md` · stato draft
- [Activity — app/Support/ eliminato](#no-app-support-queueable-actions-1051fd06fd) · `wiki/concepts/no-app-support-queueable-actions.md` · stato draft
- [No Services / No Support — QueueableAction only](#no-services-no-support-queueable-actions-5a3c50107f) · `wiki/concepts/no-services-no-support-queueable-actions.md`
- [QueueableAction — unico ingresso execute](#queueable-action-execute-entrypoint-fdf71edc8e) · `wiki/concepts/queueable-action-execute-entrypoint.md` · stato draft
- [QueueableAction trait — Activity](#queueable-action-trait-mandatory-bd87d37d25) · `wiki/concepts/queueable-action-trait-mandatory.md` · stato draft
- [Schemas & Tables Pattern](#schemas-tables-pattern-dd855b94fe) · `wiki/concepts/schemas-tables-pattern.md` · stato draft
- [XotBaseResource Zen Pattern](#xotbase-resource-zen-pattern-a36b3b0bb7) · `wiki/concepts/xotbase-resource-zen-pattern.md`
- [Anti patterns](#anti-patterns-0d213c4d81) · `wiki/patterns/anti-patterns.md`
- [QueueableAction execute entrypoint](#queueable-action-execute-entrypoint-f4f685020c) · `wiki/rules/queueable-action-execute-entrypoint.md`
- [Topic anti-pattern](#anti-pattern-ede649bdb5) · `wiki/topics/anti-pattern.md`
- [Topic architecture](#architecture-a14a7698b5) · `wiki/topics/architecture.md` · stato active
- [Topic architettura](#architettura-f4e7ac9171) · `wiki/topics/architettura.md` · stato active

<a id="architecture-8f6366fd8e"></a>

## Activity: architettura (diagramma non allineato al codice)

Fonte `ARCHITECTURE.md` · stato stale

Testo uguale o quasi a [Architecture Documentation](#architecture-4e03c430fc). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.


<a id="critical-migration-constraints-dcfdb1b9b3"></a>

## ⚠️ CRITICAL: MAI FARE migrate:refresh/fresh/rollback O --force 🔴🔴

Fonte `CRITICAL_MIGRATION_CONSTRAINTS.md`

Testo uguale o quasi a [⚠️ CRITICAL: MAI FARE migrate:refresh/fresh/rollback O --force 🔴🔴](../argomenti/dati.md#critical-migration-constraints-aab72afb3c). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.

Righe presenti solo qui:


**⚠️ CRITICAL: MAI FARE migrate:refresh/fresh/rollback O --force 🔴🔴**


<a id="database-schema-41ac4d4405"></a>

## Activity Module Database Schema

Fonte `DATABASE-SCHEMA.md`

# Activity Module — Database Schema

## activities Table

```sql
id BIGINT PRIMARY KEY AUTO_INCREMENT
log_name VARCHAR(255) DEFAULT 'default'
description TEXT
subject_id UUID NULL
subject_type VARCHAR(255) NULL
causer_id UUID NULL
causer_type VARCHAR(255) NULL
properties LONGTEXT (JSON)
created_at, updated_at TIMESTAMP
```

- **Polymorphic:** subject_id + subject_type (can be any model)
- **Causer:** User performing the action
- **Properties:** JSON metadata (email, old values, etc.)


<a id="migrations-cb9d5b8565"></a>

## Activity — Migrazioni

Fonte `MIGRATIONS.md`

Testo uguale o quasi a [Activity: Migrazioni](../argomenti/dati.md#migrations-4b178d34aa). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.

Righe presenti solo qui:


**Activity — Migrazioni**


<a id="on-demand-pattern-f9bad3ffd7"></a>

## On-Demand Pattern — Module Activity

Fonte `ON-DEMAND-PATTERN.md`

# On-Demand Pattern — Module **Activity**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo Module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

```bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
```

### Local vs Global

- **Locali** → Usa  (module-specific)
- **Globali** → Usa  (project-wide)

## Struttura di Questo Modulo

```
./laravel/Modules/Activity/docs/
├── wiki/                    # Knowledge base locale
│   ├── rules/index.md      # Indice rules modulo-specifiche
│   ├── skills/index.md     # Indice skills modulo-specifiche
│   ├── commands/index.md   # Indici commands
│   └── memories/index.md   # Indice memories
└── ON-DEMAND-PATTERN.md     # Questo file
```

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c Activity` |
| Wiki locale | `Read ./laravel/Modules/Activity/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante** — Non elencare rules in agents.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/Activity/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

## Eccezioni

- **Emergency fixes**: Puoi caricare regole aggiuntive se bloccante
- **Cross-module**: Quando un task tocca più moduli, carica i rispettivi local wiki

## Riferimenti

- [Global On-Demand Pattern](../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="patterns-33b2d9ba43"></a>

## Activity Module Patterns

Fonte `PATTERNS.md`

Testo uguale o quasi a [Activity Module: Patterns](../argomenti/architettura.md#patterns-25969847e2). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.

Righe presenti solo qui:


**Activity Module — Patterns**


<a id="accessor-delegation-pattern-015ad1a796"></a>

## Accessor Delegation Pattern (SACRO)

Fonte `accessor-delegation-pattern.md` · stato draft

Testo uguale o quasi a [Accessor Delegation Pattern (SACRO)](../argomenti/documentazione-e-agenti.md#accessor-delegation-pattern-1a258b8def). Originale: `git cat-file -p b2fa075a30501d0db193ecbb01da888c80d2e6f5`.

Righe presenti solo qui:


**Accessor Delegation Pattern (SACRO)**


<a id="list-log-activities-action-6c8a67fd3c"></a>

## ListLogActivitiesAction - Documentazione Completa

Fonte `actions/list-log-activities-action.md`

# ListLogActivitiesAction - Documentazione Completa

## Panoramica

`ListLogActivitiesAction` è un'Action Filament completa per visualizzare lo storico delle attività di un record direttamente da una tabella. Fornisce un'interfaccia user-friendly per accedere rapidamente alle informazioni di audit trail.

## Business Logic

L'Action implementa la logica per:

### 1. Visualizzazione Attività Recenti
- Mostra le ultime 5 attività in un modal elegante
- Visualizzazione avatar e nome dell'utente che ha effettuato le modifiche
- Orario formattato delle modifiche
- Indicatore visivo per modifiche vs altre operazioni

### 2. Auto-Discovery Intelligente
- Trova automaticamente la Resource Filament per il modello
- Identifica la pagina delle attività appropriata
- Gestisce casi edge con fallback alla pagina base

### 3. Navigazione Fluida
- Transizione seamless dal modal alla pagina completa
- Mantiene il contesto del record selezionato
- Preserva filtri e ordinamento

## Implementazione Tecnica

### Estensione della Classe Base
```php
class ListLogActivitiesAction extends XotBaseAction
```

**Caratteristiche Tecniche**:
- Estende `Modules\Xot\Filament\Actions\XotBaseAction` (regola Laraxot)
- Implementa `setUp()` per configurazione completa
- Usa traduzioni strutturate del modulo Activity (NO label hardcoded)
- Supporta injection di dipendenze tramite closure

### ⚠️ Filament 4 - Panel Context Automatico

**IMPORTANTE**: Questo progetto utilizza **Filament 4**, NON Filament 3.

In Filament 4, quando si chiama `Resource::getUrl()` da un contesto Livewire (come `ListRecords`), Filament **determina automaticamente il panel corretto** dal contesto del livewire. Non è necessario passare esplicitamente il panel.

**✅ CORRETTO (Filament 4)**:
```php
// Filament 4 determina automaticamente il panel dal contesto
return $resource::getUrl('log-activity', ['record' => $record]);
```

**❌ ERRATO**:
```php
// NON esiste Filament\Support\Facades\Filament::getCurrentPanel() in Filament 4
$panel = Filament::getCurrentPanel(); // ❌ CLASSE NON ESISTENTE
return $resource::getUrl('log-activity', ['record' => $record], panel: $panelId);
```

Vedi [Filament 4 Important Notes](../../../../../../docs/filament4-important.md) per dettagli completi.

### Metodi Principali

#### `setUp()`
Configura completamente l'Action:
- Label, tooltip, icona e colore
- Contenuto modal dinamico
- Azione di navigazione

#### `getActivitiesModalContent()`
Genera HTML per il modal:
- Query attività con eager loading
- Rendering componenti responsive
- Gestione casi vuoti

#### `navigateToFullActivitiesPage()`
Gestisce navigazione:
- Auto-discovery pagina appropriata
- Redirect con parametri corretti
- Fallback intelligente

## Utilizzo Pratico

### In una Resource Filament

```php
<?php

namespace Modules\IndennitaResponsabilita\Filament\Resources\IndennitaResponsabilitaResource;

use Modules\Activity\Filament\Actions\ListLogActivitiesAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

class IndennitaResponsabilitaResource extends XotBaseResource
{
    protected function getTableActions(): array
    {
        return [
            ListLogActivitiesAction::make(),
        ];
    }
}
```

### In una Page Custom

```php
<?php

class MyCustomPage extends XotBasePage
{
    protected function getActions(): array
    {
        return [
            ListLogActivitiesAction::make()
                ->record($this->record),
        ];
    }
}
```

## Configurazione Avanzata

### Personalizzazione Comportamento

```php
ListLogActivitiesAction::make()
    ->label('Storico Personalizzato')
    ->icon('heroicon-o-document-text')
    ->color('primary')
    ->modalHeading('Modifiche Record')
```

### Override Auto-Discovery

```php
ListLogActivitiesAction::make()
    ->action(function (Model $record): void {
        // Logica personalizzata per navigazione
        $this->redirect(MyCustomActivityPage::getUrl(['record' => $record]));
    })
```

## Traduzioni

L'Action usa le traduzioni strutturate del modulo Activity:

### File Traduzioni (IT)
```php
// lang/it/actions.php
'list_log_activities' => [
    'label' => 'Cronologia',
    'tooltip' => 'Visualizza storico modifiche',
    'modal' => [
        'heading' => 'Storico Modifiche',
        'description' => 'Visualizza tutte le modifiche',
    ],
    'view_all' => 'Visualizza Tutto',
    'close' => 'Chiudi',
]
```

### File Traduzioni (EN)
```php
// lang/en/actions.php
'list_log_activities' => [
    'label' => 'History',
    'tooltip' => 'View modification history',
    'modal' => [
        'heading' => 'Modification History',
        'description' => 'View all modifications',
    ],
    'view_all' => 'View All',
    'close' => 'Close',
]
```

## Integrazione con Altri Moduli

### Pattern Consigliato
1. **Aggiungere nelle Table Actions** di ogni Resource importante
2. **Configurare traduzioni** per coerenza UI
3. **Testare con modelli diversi** per verificare auto-discovery
4. **Personalizzare se necessario** per casi specifici

### Esempi di Integrazione

#### Modulo Performance
```php
// PerformanceResource.php
protected function getTableActions(): array
{
    return [
        ListLogActivitiesAction::make(),
        // Altre actions...
    ];
}
```

#### Modulo User
```php
// UserResource.php
protected function getTableActions(): array
{
    return [
        Tables\Actions\EditAction::make(),
        ListLogActivitiesAction::make(),
        Tables\Actions\DeleteAction::make(),
    ];
}
```

## Testing

### Test Unitari
```php
<?php

use Modules\Activity\Filament\Actions\ListLogActivitiesAction;
use Modules\Performance\Models\Performance;

it('can render activities modal content', function () {
    $record = Performance::factory()->create();

    $action = ListLogActivitiesAction::make();
    $content = $action->getActivitiesModalContent($record);

    expect($content)->toContain('Modifiche');
    expect($content)->toContain('Nessuna modifica');
});
```

### Test Integrazione
```php
it('navigates to correct activities page', function () {
    $record = Performance::factory()->create();

    // Test auto-discovery
    $pageClass = $action->getActivitiesPageClass($record);
    expect($pageClass)->toBeString();
    expect(class_exists($pageClass))->toBeTrue();
});
```

## Troubleshooting

### Problema: Modal Vuoto
**Causa**: Nessuna attività registrata per il record
**Soluzione**: Verificare che il modello abbia il trait `HasActivityLog` configurato

### Problema: Navigazione Fallita
**Causa**: Pagina delle attività non trovata
**Soluzione**: Verificare che esista una pagina `List{ModelName}LogActivities` per il modello

### Problema: Traduzioni Mancanti
**Causa**: Chiavi di traduzione non definite
**Soluzione**: Aggiungere chiavi in `lang/it/actions.php` e `lang/en/actions.php`

## Best Practices

### ✅ Pattern Corretto
- Usa sempre nelle table actions delle risorse importanti
- Lascia che l'auto-discovery trovi la pagina appropriata
- Personalizza solo se necessario per casi specifici

### ❌ Anti-Pattern
- Non estendere l'Action per modifiche minori
- Non disabilitare l'auto-discovery senza motivo
- Non duplicare logica di rendering attività

## Performance

### Ottimizzazioni Implementate
- **Eager Loading**: Caricamento causer con le attività
- **Limit Query**: Solo ultime 5 attività per modal
- **Lazy Evaluation**: Calcolo solo quando necessario
- **Cache Friendly**: Nessun impatto su performance tabella

### Considerazioni
- L'Action non carica attività fino all'apertura del modal
- Query ottimizzate con indici appropriati
- Rendering HTML on-demand per performance

## Collegamenti

### Documentazione Correlata
- [ListLogActivities Page](../list-log-activities.md)
- [Activity Log Setup](../setup.md)
- [Spatie Activity Log](https://spatie.be/docs/laravel-activitylog)

### Esempi di Utilizzo
- [Performance Module Integration](../../performance/docs/activity-integration.md)
- [User Module Integration](../../user/docs/activity-integration.md)

*Ultimo aggiornamento: Sistema di documentazione automatica*


<a id="actions-convention-cc2493b974"></a>

## Actions Convention

Fonte `actions-convention.md`

Testo uguale o quasi a [Actions Convention](../argomenti/documentazione-e-agenti.md#actions-convention-ee49b383bc). Originale: `git cat-file -p ee4dcddc525c6e6c86f5388d28ab86851b8fb990`.

Righe presenti solo qui:


**Actions Convention**


<a id="advanced-event-sourcing-patterns-1-549fc07cc4"></a>

## Advanced Event Sourcing Patterns for Healthcare Applications

Fonte `advanced-event-sourcing-patterns-1.md`

<a id="advanced-event-sourcing-patterns-1-549fc07cc4-introduction"></a>
<a id="advanced-event-sourcing-patterns-1-549fc07cc4-core-concepts"></a>
<a id="advanced-event-sourcing-patterns-1-549fc07cc4-implementation-in-healthcare"></a>
<a id="advanced-event-sourcing-patterns-1-549fc07cc4-practical-examples"></a>
<a id="advanced-event-sourcing-patterns-1-549fc07cc4-performance-considerations"></a>
<a id="advanced-event-sourcing-patterns-1-549fc07cc4-best-practices"></a>
<a id="advanced-event-sourcing-patterns-1-549fc07cc4-real-world-use-cases"></a>

Testo uguale o quasi a [Advanced Event Sourcing Patterns for Healthcare Applications](../argomenti/event-sourcing.md#advanced-event-sourcing-patterns-1-d62bd87ab1), [Topic event-sourcing](raccolta-conoscenza-parte-a.md#event-sourcing-2b586fa871). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.


<a id="advanced-event-sourcing-patterns-duplicate-5202ebc159"></a>

## Advanced Event Sourcing Patterns for Healthcare Applications

Fonte `advanced-event-sourcing-patterns-duplicate.md`

<a id="advanced-event-sourcing-patterns-duplicate-5202ebc159-introduction"></a>
<a id="advanced-event-sourcing-patterns-duplicate-5202ebc159-core-concepts"></a>
<a id="advanced-event-sourcing-patterns-duplicate-5202ebc159-implementation-in-healthcare"></a>
<a id="advanced-event-sourcing-patterns-duplicate-5202ebc159-practical-examples"></a>
<a id="advanced-event-sourcing-patterns-duplicate-5202ebc159-performance-considerations"></a>
<a id="advanced-event-sourcing-patterns-duplicate-5202ebc159-best-practices"></a>
<a id="advanced-event-sourcing-patterns-duplicate-5202ebc159-real-world-use-cases"></a>

Testo uguale o quasi a [Advanced Event Sourcing Patterns for Healthcare Applications](../argomenti/event-sourcing.md#advanced-event-sourcing-patterns-1-d62bd87ab1), [Topic event-sourcing](raccolta-conoscenza-parte-a.md#event-sourcing-2b586fa871). Originale: `git cat-file -p d1378ec0d6d7ccc0b6dfc956b21800796dc4eba9`.


<a id="advanced-event-sourcing-patterns-healthcare-applications-d9b759360c"></a>

## Advanced Event Sourcing Patterns for Healthcare Applications

Fonte `advanced-event-sourcing-patterns-healthcare-applications.md`

<a id="advanced-event-sourcing-patterns-healthcare-applications-d9b759360c-introduction"></a>
<a id="advanced-event-sourcing-patterns-healthcare-applications-d9b759360c-core-concepts"></a>
<a id="advanced-event-sourcing-patterns-healthcare-applications-d9b759360c-implementation-in-healthcare"></a>
<a id="advanced-event-sourcing-patterns-healthcare-applications-d9b759360c-practical-examples"></a>
<a id="advanced-event-sourcing-patterns-healthcare-applications-d9b759360c-performance-considerations"></a>
<a id="advanced-event-sourcing-patterns-healthcare-applications-d9b759360c-best-practices"></a>
<a id="advanced-event-sourcing-patterns-healthcare-applications-d9b759360c-real-world-use-cases"></a>

Testo uguale o quasi a [Advanced Event Sourcing Patterns for Healthcare Applications](../argomenti/event-sourcing.md#advanced-event-sourcing-patterns-1-d62bd87ab1), [Topic event-sourcing](raccolta-conoscenza-parte-a.md#event-sourcing-2b586fa871). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.


<a id="advanced-event-sourcing-patterns-7d105d0e06"></a>

## Advanced Event Sourcing Patterns for Healthcare Applications

Fonte `advanced-event-sourcing-patterns.md` · stato draft

<a id="advanced-event-sourcing-patterns-7d105d0e06-practical-examples"></a>
<a id="advanced-event-sourcing-patterns-7d105d0e06-performance-considerations"></a>
<a id="advanced-event-sourcing-patterns-7d105d0e06-real-world-use-cases"></a>
<a id="advanced-event-sourcing-patterns-7d105d0e06-introduction"></a>
<a id="advanced-event-sourcing-patterns-7d105d0e06-core-concepts"></a>
<a id="advanced-event-sourcing-patterns-7d105d0e06-implementation-in-healthcare"></a>

Testo uguale o quasi a [Advanced Event Sourcing Patterns for Healthcare Applications](../argomenti/event-sourcing.md#advanced-event-sourcing-patterns-1-d62bd87ab1), [Topic event-sourcing](raccolta-conoscenza-parte-a.md#event-sourcing-2b586fa871), [Event sourcing patterns](#event-sourcing-patterns-8c7b7fb055). Originale: `git cat-file -p fd24ceb46053d277925622a200b8990ea9337dd3`.

Righe presenti solo qui:


**References**

- [Domain-Driven Design by Eric Evans](https://domainlanguage.com/ddd/)Event Sourcing provides a robust foundation for healthcare applications by ensuring data integrity, auditability, and flexibility. By implementing these advanced patterns, `<nome progetto>` can build a system that not only meets current requirements but can also evolve with future needs.


<a id="advanced-event-sourcing-patterns-bffce3e2c6"></a>

## Advanced Event Sourcing Patterns for Healthcare Applications

Fonte `advanced_event_sourcing_patterns.md`

<a id="advanced-event-sourcing-patterns-bffce3e2c6-introduction"></a>
<a id="advanced-event-sourcing-patterns-bffce3e2c6-core-concepts"></a>
<a id="advanced-event-sourcing-patterns-bffce3e2c6-implementation-in-healthcare"></a>
<a id="advanced-event-sourcing-patterns-bffce3e2c6-practical-examples"></a>
<a id="advanced-event-sourcing-patterns-bffce3e2c6-performance-considerations"></a>
<a id="advanced-event-sourcing-patterns-bffce3e2c6-best-practices"></a>
<a id="advanced-event-sourcing-patterns-bffce3e2c6-real-world-use-cases"></a>

Testo uguale o quasi a [Advanced Event Sourcing Patterns for Healthcare Applications](../argomenti/event-sourcing.md#advanced-event-sourcing-patterns-1-d62bd87ab1), [Topic event-sourcing](raccolta-conoscenza-parte-a.md#event-sourcing-2b586fa871), [Event sourcing patterns](#event-sourcing-patterns-8c7b7fb055). Originale: `git cat-file -p dd545970dea4baccb0f0ca9e37e12aa54cc0854a`.


<a id="anti-pattern-model-env-hack-606176d3b6"></a>

## Anti-Pattern: Environment-Specific Logic in Models

Fonte `anti-pattern-model-env-hack.md`

# Anti-Pattern: Environment-Specific Logic in Models

## Il Problema

```php
// ❌ ERRATO - MAI FARE QUESTO
class Activity extends Model
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        // HACK: Anti-pattern!
        if (app()->environment('testing')) {
            $this->connection = config('database.default');
        }
    }
}
```

## Perché è una Cagata

1. **Violazione Single Responsibility Principle**
   - Il modello gestisce dati, non configurazione ambientale
   - Mescola logica di business con logica di deployment

2. **Mascheramento del Problema Reale**
   - Il problema è la configurazione DB di test, non il modello
   - Invece di fixare `.env.testing` o `TestCase`, si bypassa
   - Il debito tecnico rimane nascosto

3. **Comportamento Implicito e Pericoloso**
   - Non è ovvio leggendo il codice
   - Può causare bug subdoli in produzione
   - Difficile da debuggare quando fallisce

4. **Accoppiamento Indesiderato**
   - Il modello dipende dall'ambiente
   - Non è più riutilizzabile in contesti diversi
   - Testing diventa più difficile, non più facile

## Soluzione Corretta

### Opzione 1: Configurazione TestCase (Consigliata)

```php
// ✅ CORRETTO
class TestCase extends XotBaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Configura DB per test
        config(['database.connections.activity' => [
            'driver' => 'mysql',
            'database' => 'test_db',
            // ...
        ]]);
    }
}
```

### Opzione 2: phpunit.xml Configuration

```xml
<!-- ✅ CORRETTO -->
<phpunit>
    <php>
        <env name="DB_CONNECTION" value="mysql"/>
        <env name="DB_DATABASE" value="<nome progetto>_test"/>
    </php>
</phpunit>
```

### Opzione 3: TenantServiceProvider per Test

```php
// ✅ CORRETTO - Configurazione dinamica nel provider
class TenantServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->environment('testing')) {
            // Clona connessione di default per tenant
            $this->cloneDefaultConnectionForTesting();
        }
    }
}
```

## Zen del Testing

> "Se il test richiede un hack nel modello, il test sbagliato non è."

La filosofia DRY + KISS + Laraxot richiede:
- Configurazione esplicita, non implicita
- Separazione chiara tra codice e configurazione
- Nessun accoppiamento tra modelli e ambiente

## Collegamenti

- [Testing Strategy](./testing-strategy.md)
- [XotBaseTestCase Rule](./xotbasetestcase-rule.md)


<a id="anti-pattern-redundant-property-override-3c168bc221"></a>

## Anti-Pattern: Redundant Property Override in Extended Models

Fonte `anti-pattern-redundant-property-override.md`

# Anti-Pattern: Redundant Property Override in Extended Models

## Il Problema

```php
// ❌ ERRATO - MAI FARE QUESTO
namespace Modules\Activity\Models;

use Spatie\Activitylog\Models\Activity as SpatieActivity;

class Activity extends SpatieActivity
{
    // VIOLAZIONE: Il parent già definisce questa proprietà!
    protected $table = 'activity_log';  // CAGATA!

    protected $fillable = [
        // ...
    ];
}
```

## Perché è una Cagata

1. **Violazione DRY** - La proprietà è già definita nel parent `Spatie\Activitylog\Models\Activity`
2. **Debito Tecnico** - Se Spatie cambia il nome tabella, il nostro override rompe l'aggiornamento
3. **Confusione** - Chi legge il codice pensa ci sia una ragione specifica per l'override
4. **Manutenzione** - Doppio punto di verità, aggiornamenti più complessi

## Regola d'Oro

> **MAI** sovrascrivere proprietà già definite nella classe base, **a meno che**:
> - La logica di business lo richieda esplicitamente
> - Si stia cambiando comportamento (non solo ripetendo)
> - Ci sia un commento che spiega il perché

## Esempio Corretto

```php
// ✅ CORRETTO
namespace Modules\Activity\Models;

use Spatie\Activitylog\Models\Activity as SpatieActivity;

class Activity extends SpatieActivity
{
    // NIENTE override di $table - ereditato dal parent

    // Aggiungiamo SOLO ciò che serve (campi fillable estesi)
    /** @var list<string> */
    protected $fillable = [
        'id',
        'log_name',
        'description',
        'subject_type',
        'event',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties',
    ];
}
```

## Quando è OK Sovrascrivere

```php
// ✅ OK - Cambio comportamento con motivazione
class CustomActivity extends SpatieActivity
{
    /**
     * Override necessario per multi-tenancy.
     * Ogni tenant ha il proprio schema activity_log.
     */
    public function getTable(): string
    {
        return Tenant::current()?->getActivityTable() ?? 'activity_log';
    }
}
```

## Collegamenti

- [Ereditarietà e Override](../../docs/inheritance-overrides.md)
- [DRY Principle](../../docs/dry-principle.md)
- [Spatie ActivityLog Docs](https://spatie.be/docs/laravel-activitylog/)

## Checklist Review

- [ ] Verificare che il parent non definisca già la proprietà
- [ ] Se override necessario, documentare il perché
- [ ] Preferire composition over inheritance quando possibile
- [ ] Review di codice: flaggare ridondanze


<a id="dedicated-connection-59823a1dcb"></a>

## Activity Module — Database Connection: Pattern Corretto

Fonte `architecture/dedicated-connection.md` · stato draft

# Activity Module: Database Connection: Pattern Corretto

## Regola definitiva

**Tutti i modelli del modulo Activity DEVONO dichiarare:**

```php
/** @var string */
protected $connection = 'activity';
```

Questo vale per: `BaseModel`, `Activity`, `Snapshot`, `StoredEvent`.

---

## Perché `/** @var string */` e NON `/** @var string|null */`

- La connessione `'activity'` è **garantita e sempre presente** in `database.php`
- Il tipo `string` (non nullable) è più preciso: non c'è caso in cui la connessione sia null
- `XotBaseModel` usa la stessa convenzione: `/** @var string */ $connection = 'xot'`
- I moduli che sovrascrivono `$connection` mantengono il tipo `string` non nullable

```
Eloquent\Model::$connection      → protected $connection;     (implicitly nullable)
XotBaseModel::$connection        → /** @var string */ = 'xot' (stringa garantita)
BaseModel::$connection           → /** @var string */ = 'activity' (stessa convenzione)
Activity/Snapshot/StoredEvent    → /** @var string */ = 'activity' (tutti allineati)
```

---

## Configurazione in database.php

La connessione `activity` deve esistere in `config/database.php` con fallback ai valori default:

```php
'activity' => [
    'driver' => 'mysql',
    'url' => env('DB_URL'),
    'host' => env('DB_HOST_ACTIVITY', env('DB_HOST', '127.0.0.1')),
    'port' => env('DB_PORT_ACTIVITY', env('DB_PORT', '3306')),
    'database' => env('DB_DATABASE_ACTIVITY', env('DB_DATABASE', 'laravel')),
    'username' => env('DB_USERNAME_ACTIVITY', env('DB_USERNAME', 'root')),
    'password' => env('DB_PASSWORD_ACTIVITY', env('DB_PASSWORD', '')),
    // ... parametri standard mysql
],
```

Il **doppio fallback** `env('DB_DATABASE_ACTIVITY', env('DB_DATABASE'))` è la chiave:
- **In testing**: nessun `DB_DATABASE_ACTIVITY` in `.env.testing` → usa `DB_DATABASE` → stesso DB fisico
- **In production**: se si vuole DB separato, aggiungere `DB_DATABASE_ACTIVITY` al `.env`

---

## .env.testing: NESSUNA variabile ACTIVITY

```bash
# ✅ CORRETTO: .env.testing
DB_DATABASE=<nome progetto>_data_test=======
DB_DATABASE=techplanner_data_test
DB_USERNAME=marco
DB_PASSWORD=[segreto locale, non nel repo]
# NESSUNA DB_DATABASE_ACTIVITY, DB_USERNAME_ACTIVITY, DB_PASSWORD_ACTIVITY
```

Il fallback in `database.php` garantisce che la connessione `activity` usi automaticamente
`<nome progetto>_data_test` senza configurazione aggiuntiva nei test.=======
`techplanner_data_test` senza configurazione aggiuntiva nei test.

---

## TestCase: connectionsToTransact

Il `TestCase` del modulo Activity deve includere `'activity'` per il rollback automatico:

```php
protected $connectionsToTransact = [
    'mysql',
    'activity',
    'user',
];
```

---

## Anti-Pattern da evitare

```php
// ❌ SBAGLIATO: nullable quando non serve
/** @var string|null */
protected $connection = 'activity';

// ❌ SBAGLIATO: null annulla la connessione dedicata, usa mysql default
protected $connection = null;

// ❌ SBAGLIATO: nessuna connessione = eredita 'xot' da XotBaseModel
// (per modelli Activity NON è corretto usare la connessione 'xot')
```

---

## Lezione appresa

- La connessione `'activity'` deve **esistere in database.php**: senza di essa tutti i test falliscono
- Il fallback `env('DB_DATABASE_ACTIVITY', env('DB_DATABASE'))` permette testing senza DB separato
- Il pattern `user` (OAuth/Passport) e il pattern `activity` seguono la stessa logica: connessione named con fallback
- Doc correlata: `laravel/Modules/Activity/docs/database-connections.md`


<a id="structure-21124eb80b"></a>

## Modulo Activity

Fonte `architecture/structure.md` · stato draft

Testo uguale o quasi a [Modulo Activity](raccolta-funzionalita-parte-a.md#structure-762facfb81). Originale: `git cat-file -p 040f82dc7b27efc1f7f7a0bcba9ac8091f913fe9`.

Righe presenti solo qui:


**Modulo Activity**

Data: 2025-04-23 19:09:55


<a id="architecture-rules-0166b43811"></a>

## Architecture rules (puntatore)

Fonte `architecture-rules.md` · stato draft

Testo uguale o quasi a [Architecture rules (puntatore)](../argomenti/documentazione-e-agenti.md#architecture-rules-9be7c78118). Originale: `git cat-file -p e4715a965c73ec463c33ae855f8fa3566e069b5d`.

Righe presenti solo qui:


**Architecture rules (puntatore)**


<a id="architecture-4e03c430fc"></a>

## Architecture Documentation

Fonte `architecture.md` · stato stale

---
title: "Activity Module Architecture"
type: architecture
tags: [module, architecture, audit]
created: 2026-07-28
updated: 2026-07-28
---
---
title: "Activity: architettura (diagramma non allineato al codice)"
type: reference
status: stale
module: Activity
updated: 2026-10-14
tags: [activity, architecture, stale]
qmd: "activity architettura diagramma repositories services projections stale"
---

> Nota 2026-10-14 (docs-audit): il diagramma elenca Repositories, Services, Commands e Projections che non esistono in `app/` (cartelle reali: Actions, Adapters, Console, Contracts, Datas, Enums, Events, Exceptions, Filament, Http, Listeners, Models, Providers, Traits, View; `Support` assente, riverificato 2026-10-23). Il modulo non ha un layer Services (regola no-services). Fonte corretta: [README.md](../../README.md) e [wiki/concepts/queueable-action-execute-entrypoint.md](#queueable-action-execute-entrypoint-fdf71edc8e). Contenuto non riscritto, verificare prima di usarlo.

### Architecture Documentation
#### Activity Module Architecture

##### System Overview

The Activity module provides a comprehensive activity logging and event sourcing system for the Laraxot ecosystem. This document describes the module's architecture, components, and design patterns.

##### Core Components

Vedi [wiki/concepts/queueable-action-execute-entrypoint.md](#queueable-action-execute-entrypoint-fdf71edc8e) per la mappa Actions attuale (no Services layer).

```
Activity Module Architecture
┌─────────────────────────────────────────────────────────────┐
│                     Activity Module                          │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Models     │  │ Repositories │  │  Services    │       │
│  │              │  │              │  │              │       │
│  │ ActivityLog  │  │ ActivityRepo │  │ ActivitySvc  │       │
│  │ StoredEvent  │  │ EventRepo    │  │ EventSvc     │       │
│  │ Snapshot     │  │ SnapRepo     │  │ SnapSvc      │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Events     │  │   Commands   │  │  Projections │       │
│  │              │  │              │  │              │       │
│  │ DomainEvent  │  │ CreateAct    │  │ ActivityView │       │
│  │ StoredEvt    │  │ UpdateAct    │  │ EventView    │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Policies   │  │   Actions    │  │   Pages      │       │
│  │              │  │              │  │              │       │
│  │ ActPolicy    │  │ LogAct       │  │ ActListPage  │       │
│  │ EvtPolicy    │  │ RevAct       │  │ EvtListPage  │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
└─────────────────────────────────────────────────────────────┘
```

##### Data Flow

#### Quality Gates
✅ PHPStan L10: Executed (2026-07-28)# Architecture Documentation

#### Activity Module Architecture

##### System Overview

The Activity module provides a comprehensive activity logging and event sourcing system for the Laraxot ecosystem. This document describes the module's architecture, components, and design patterns.

##### Core Components

Vedi [wiki/concepts/queueable-action-execute-entrypoint.md](#queueable-action-execute-entrypoint-fdf71edc8e) per la mappa Actions attuale (no Services layer).

```
Activity Module Architecture
┌─────────────────────────────────────────────────────────────┐
│                     Activity Module                          │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Models     │  │ Repositories │  │  Services    │       │
│  │              │  │              │  │              │       │
│  │ ActivityLog  │  │ ActivityRepo │  │ ActivitySvc  │       │
│  │ StoredEvent  │  │ EventRepo    │  │ EventSvc     │       │
│  │ Snapshot     │  │ SnapRepo     │  │ SnapSvc      │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Events     │  │   Commands   │  │  Projections │       │
│  │              │  │              │  │              │       │
│  │ DomainEvent  │  │ CreateAct    │  │ ActivityView │       │
│  │ StoredEvt    │  │ UpdateAct    │  │ EventView    │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Policies   │  │   Actions    │  │   Pages      │       │
│  │              │  │              │  │              │       │
│  │ ActPolicy    │  │ LogAct       │  │ ActListPage  │       │
│  │ EvtPolicy    │  │ RevAct       │  │ EvtListPage  │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
└─────────────────────────────────────────────────────────────┘
```

##### Data Flow

#### Quality Gates
✅ PHPStan L10: Executed (2026-07-28)
### Architecture Documentation

#### Activity Module Architecture

##### System Overview

The Activity module provides a comprehensive activity logging and event sourcing system for the Laraxot ecosystem. This document describes the module's architecture, components, and design patterns.

##### Core Components

Vedi [wiki/concepts/queueable-action-execute-entrypoint.md](#queueable-action-execute-entrypoint-fdf71edc8e) per la mappa Actions attuale (no Services layer).

```
Activity Module Architecture
┌─────────────────────────────────────────────────────────────┐
│                     Activity Module                          │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Models     │  │ Repositories │  │  Services    │       │
│  │              │  │              │  │              │       │
│  │ ActivityLog  │  │ ActivityRepo │  │ ActivitySvc  │       │
│  │ StoredEvent  │  │ EventRepo    │  │ EventSvc     │       │
│  │ Snapshot     │  │ SnapRepo     │  │ SnapSvc      │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Events     │  │   Commands   │  │  Projections │       │
│  │              │  │              │  │              │       │
│  │ DomainEvent  │  │ CreateAct    │  │ ActivityView │       │
│  │ StoredEvt    │  │ UpdateAct    │  │ EventView    │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Policies   │  │   Actions    │  │   Pages      │       │
│  │              │  │              │  │              │       │
│  │ ActPolicy    │  │ LogAct       │  │ ActListPage  │       │
│  │ EvtPolicy    │  │ RevAct       │  │ EvtListPage  │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
└─────────────────────────────────────────────────────────────┘
```

##### Data Flow

1. **Event Creation**: User actions trigger domain events
2. **Event Storage**: Events persisted to `stored_events` table
3. **Snapshot Creation**: Aggregates create snapshots for performance
4. **Projection Update**: Read models updated via event handlers
5. **Query Handling**: Projections queried for activity listings

##### Database Schema

```sql
-- Activity Logs
CREATE TABLE activity_log (
    id BIGINT PRIMARY KEY,
    log_name VARCHAR(255),
    description TEXT,
    subject_type VARCHAR(255),
    subject_id BIGINT,
    causer_type VARCHAR(255),
    causer_id BIGINT,
    properties JSON,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Event Sourcing Tables
CREATE TABLE stored_events (
    id BIGINT PRIMARY KEY,
    event_name VARCHAR(255),
    aggregate_id VARCHAR(255),
    aggregate_type VARCHAR(255),
    event_data JSON,
    created_at TIMESTAMP
);

CREATE TABLE snapshots (
    id BIGINT PRIMARY KEY,
    aggregate_id VARCHAR(255),
    aggregate_type VARCHAR(255),
    version INTEGER,
    data JSON,
    created_at TIMESTAMP
);
```

##### Design Patterns

###### 1. Repository Pattern
```php
interface ActivityRepositoryInterface
{
    public function find(int $id): ?Activity;
    public function findBySubject(string $type, int $id): Collection;
    public function paginate(int $perPage): LengthAwarePaginator;
}
```

###### 2. CQRS Pattern
- **Command Side**: Handles mutations, validates business rules
- **Query Side**: Optimized read models via projections

###### 3. Event Sourcing
```php
class ActivityCreated extends ShouldBroadcast
{
    public function __construct(
        public readonly string $activityType,
        public readonly array $data
    ) {}
}
```

###### 4. Policy-Based Authorization
```php
class ActivityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('activities.view');
    }
}
```

##### Integration Points

| Component | Integration | Purpose |
|-----------|-------------|---------|
| Xot | BaseRepository | Generic repository patterns |
| User | UserModel | User activity tracking |
| Filament | ActivityResource | Admin UI integration |
| spatie/laravel-activitylog | Third-party | Alternative logging |
| spatie/laravel-event-sourcing | Core dependency | Event sourcing engine |

##### Performance Considerations

1. **Database Indexing**: Composite indexes on `subject_type`, `causer_type`
2. **Caching**: Redis cache for activity counts (TTL: 5 minutes)
3. **Pagination**: Cursor-based pagination for large datasets
4. **Archiving**: Old events archived to separate table

##### Scaling Strategy

- **Horizontal**: Read replicas for query-heavy operations
- **Vertical**: Index optimization for write-heavy periods
- **Event Sourcing**: Enables temporal querying and replay

##### Extension Points

1. **Event Handlers**: Add custom handlers via service container
2. **Projectors**: Create new projections for specialized views
3. **Middleware**: Add activity logging middleware to routes
4. **Custom Events**: Extend base event classes

##### Related Documentation

- [Security](raccolta-sicurezza.md#security-f6ed156e4b)
- [Quality](../../QUALITY.md)
- [Performance](../../PERFORMANCE.md)
- [Testing](raccolta-verifiche-parte-b.md#testing-4da5f2fd7b)
- [Testing](raccolta-verifiche-parte-b.md#testing-4da5f2fd7b)
- [Security](raccolta-sicurezza.md#security-013c61324b)
- [Quality](raccolta-storie-e-requisiti.md#quality-15f87b2da9)
- [Performance](../../PERFORMANCE.md) _(target mancante, verificato 2026-10-14)_
- [Testing](raccolta-verifiche-parte-b.md#testing-c7f6993de0)


<a id="basemodel-connection-why-activity-not-null-d0e5a3a403"></a>

## BaseModel Activity: Perché $connection = 'activity' e NON null

Fonte `basemodel-connection-why-activity-not-null.md` · stato draft

# BaseModel Activity: Perché $connection = 'activity' e NON null

## Risposta diretta

**NO, non è corretto avere `protected $connection = null` nel BaseModel del modulo Activity.**

Il BaseModel deve avere `protected $connection = 'activity'`.

## Ragionamento

### 1. Architettura TenantServiceProvider

TenantServiceProvider crea a runtime una connessione per ogni modulo attivo. Per il modulo Activity, `getSnakeName()` restituisce `'activity'`, quindi la connessione si chiama `'activity'`. La connessione punta allo stesso DB del default (o a `DB_DATABASE_ACTIVITY` se configurato).

### 2. Cosa significa $connection = null

In Eloquent, `$connection = null` significa: **usa la connessione default** (`config('database.default')` = `'mysql'`).

### 3. Cosa significa $connection = 'activity'

Usa la connessione dedicata creata da TenantServiceProvider per il modulo Activity.

### 4. Perché il modulo Activity deve usare 'activity'

- **DatabaseTransactions**: il TestCase ha `$connectionsToTransact = ['mysql', 'activity', 'user']`. Se i modelli usassero `null` (mysql), i dati Activity andrebbero su mysql. Ma Activity, Snapshot, StoredEvent devono usare la connessione `'activity'` per coerenza e per permettere il rollback corretto.
- **Coerenza**: Activity, Snapshot, StoredEvent hanno tutti `$connection = 'activity'`. BaseModel è la base astratta del modulo: i modelli che lo estendono (TestActivityModel, eventuali modelli custom futuri) devono ereditare la stessa connessione.
- **Multi-tenant**: con `DB_DATABASE_ACTIVITY` in .env si può separare il database degli eventi. Con `null` si perderebbe questa possibilità.

### 5. Se BaseModel avesse $connection = null

- I modelli che estendono BaseModel userebbero mysql
- Inconsistenza: Activity, Snapshot, StoredEvent usano `'activity'`, altri modelli del modulo userebbero mysql
- I test BaseModelTest e BaseModelBusinessLogicTest fallirebbero (aspettano `getConnectionName() === 'activity'`)

## Conclusione

```php
// ✅ CORRETTO
/** @var string */
protected $connection = 'activity';

// ❌ ERRATO - non usare null
protected $connection = null;
```

## Collegamenti

- [basemodel-connection-religion (canon Xot)](../../Xot/docs/wiki/concepts/basemodel-connection-religion.md)- [fix01](prompts/fix01.txt)
- [database-connections](raccolta-architettura.md#database-connections-2314aebb91)
- [testing-testcase-database-connection-fix](raccolta-verifiche-parte-b.md#testing-testcase-database-connection-fix-e9bff7812a)

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
- [basemodel-connection-religion (canon Xot)](../../../../Xot/docs/wiki/concepts/basemodel-connection-religion.md)
~~~~~~

</details>


<a id="contracts-naming-8570a3aea6"></a>

## Contracts Naming & Placement

Fonte `contracts-naming.md`

# Contracts Naming & Placement in Activity

> A contract is an **agreement**, not a PHP keyword. We name it `*Contract` and place it under `app/Contracts/`.

## Rule

- ✅ `app/Contracts/ExampleContract.php`
- ❌ `app/Interfaces/ExampleInterface.php`

## Why

- `Contract` describes the domain concept (a pact between components).
- `interface` describes a PHP implementation detail.
- One folder (`app/Contracts/`) keeps the module language consistent and reduces cognitive noise.
- Aligned with Laravel `Illuminate\Contracts\*` convention.

## Verification

```bash
bash bashscripts/tools/check-module-contracts-naming.sh
```

See the project rule for full rationale: `docs/wiki/rules/module-contracts-naming-placement.md`.


<a id="data-models-597474d653"></a>

## Data Models

Fonte `data-models.md`

# Data Models


<a id="migrations-9e8d56dc1b"></a>

## Migrazioni del modulo Activity

Fonte `database/migrations.md`

Questo documento descrive le migrazioni del database per il modulo Activity. Ogni migrazione include un docblock e un type hint `Blueprint $table` per migliorare la leggibilità e l'analisi statica con PHPStan.

#### 2023_03_31_103350_create_activity_table.php
- Crea la tabella `activity` con i campi:
  - `id`, `log_name`, `description`, `subject`, `causer`, `properties`, `batch_uuid`, `event`, indici su `log_name`
- Utilizza una closure tipizzata e documentata:
  ```php
  /**
   * @param Blueprint $table
   */
  function (Blueprint $table) {
      // definizione colonne...
  }
  ```

#### 2023_10_30_103350_create_stored_events_table.php
- Crea la tabella `stored_events` per l'Event Sourcing con i campi:
  - `id`, `aggregate_uuid`, `aggregate_version`, `event_version`, `event_class`, `event_properties`, `meta_data`, `created_at`
- Docblock e type hint già presenti

#### 2023_10_31_103350_create_snapshots_table.php
- Crea la tabella `snapshots` con i campi:
  - `id`, `aggregate_uuid`, `aggregate_version`, `state`
- Docblock e type hint già presenti

#### Collegamenti tra versioni di migrations.md
* [migrations.md](../../../../Gdpr/docs/wiki/reference/raccolta-architettura.md#migrations-e1c370534d)
* [migrations.md](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#migrations-e1c370534d)


<a id="database-connections-2314aebb91"></a>

## Regola: Connessioni Database - Modulo Activity

Fonte `database-connections.md`

# Regola: Connessioni Database - Modulo Activity

## Principio

- **database.php**: NON aggiungere 'activity' (TenantServiceProvider la crea a runtime)
- **Modelli**: DEVONO avere `protected $connection = 'activity'`

## Perché

TenantServiceProvider crea la connessione 'activity' per ogni modulo (getSnakeName). La connessione punta allo stesso DB del default, con eventuali override via env. I modelli devono dichiararla per DatabaseTransactions e coerenza.

## Modelli che usano la connessione 'activity'

- StoredEvent, Activity, Snapshot, BaseModel (Activity), BaseActivity (Xot)

## Modelli - pattern obbligatorio

```php
/** @var string */
protected $connection = 'activity';
```

## Anti-pattern: $connection = null

**MAI** usare `protected $connection = null` nel modulo Activity. Null = connessione default (mysql), rompe coerenza e DatabaseTransactions. Vedi [basemodel-connection-why-activity-not-null](raccolta-architettura.md#basemodel-connection-why-activity-not-null-d0e5a3a403).

## .env.testing - NO variabili DB_*_ACTIVITY

NON usare DB_DATABASE_ACTIVITY, DB_USERNAME_ACTIVITY, DB_PASSWORD_ACTIVITY in .env.testing. TenantServiceProvider usa fallback dal default. Vedi [fix03](prompts/fix03.txt).

## Collegamenti

- [fix01](prompts/fix01.txt)
- [fix02](prompts/fix02.txt)
- [fix03](prompts/fix03.txt)
- [basemodel-connection-why-activity-not-null](raccolta-architettura.md#basemodel-connection-why-activity-not-null-d0e5a3a403)
- [testing-coverage-policy](raccolta-verifiche-parte-b.md#testing-coverage-policy-cea5b8c103)
- [database-connections rule](../../../.cursor/rules/database-connections.mdc)


<a id="subject-id-causer-id-uuid-migration-fix-d6a03777a1"></a>

## Fix: subject_id e causer_id devono supportare UUID

Fonte `errori/subject-id-causer-id-uuid-migration-fix.md` · stato draft

# Fix: subject_id e causer_id devono supportare UUID

## Problema

I test Activity falliscono con:

```
SQLSTATE[01000]: Warning: 1265 Data truncated for column 'subject_id' at row 1
SQLSTATE[HY000]: General error: 1366 Incorrect integer value: 'ea5a5c92-...' for column 'subject_id'
```

**Causa**: La tabella `activity_log` è stata creata con `nullableMorphs()` che genera colonne `subject_id` e `causer_id` come `unsignedBigInteger`. Il modello `User` usa UUID come primary key. Inserire un UUID in una colonna bigint causa l'errore.

## Soluzione

La migrazione `2024_01_01_000002_create_activity_table.php` deve convertire **sia** `subject_id` **che** `causer_id` in `string(36)` nel blocco `tableUpdate`:

```php
$this->tableUpdate(function (Blueprint $table): void {
    if ($this->hasColumn('subject_id')) {
        $table->string('subject_id', 36)->nullable()->change()->index();
    }
    if ($this->hasColumn('subject_type')) {
        $table->string('subject_type')->nullable()->change();
    }
    if ($this->hasColumn('causer_id')) {
        $table->string('causer_id', 36)->nullable()->change()->index();
    }
    if ($this->hasColumn('causer_type')) {
        $table->string('causer_type')->nullable()->change();
    }
    $this->updateTimestamps($table, true);
});
```

## Migrate sul DB di test

Prima di eseguire i test, migrare il DB di test:

```bash
# Dati sacri: mai migrate:fresh né --force
APP_ENV=testing DB_DATABASE=<nome progetto>_data_test DB_DATABASE_USER=<nome progetto>_user_test php artisan migrate
```

## Riferimenti

- [migration-spatie-integration.md](raccolta-architettura.md#migration-spatie-integration-881f39e36c)
- [errori-migrazione-activity-table-lezioni-1.md](raccolta-diagnostica.md#errori-migrazione-activity-table-lezioni-apprese-d3184aba51)

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
APP_ENV=testing DB_DATABASE=<nome progetto>_data_test DB_DATABASE_USER=<nome progetto>_user_test php artisan migrate:fresh --force
APP_ENV=testing DB_DATABASE=laravelpizza_data_test DB_DATABASE_USER=laravelpizza_user_test php artisan migrate:fresh --force
APP_ENV=testing DB_DATABASE=<nome progetto>_data_test DB_DATABASE_USER=<nome progetto>_user_test php artisan migrate:fresh --force (.) 9daa1718 (refactor: update project references to use `<nome progetto>` in various documentation and configuration files)APP_ENV=testing DB_DATABASE=<nome progetto>_data_test DB_DATABASE_USER=<nome progetto>_user_test php artisan migrate:fresh --force
~~~~~~

</details>


<a id="jpgraph-class-reference-comprehensive-analysis-45639cae85"></a>

## JpGraph Class Reference - Analisi Completta 2024

Fonte `jpgraph-class-reference-comprehensive-analysis.md`

# 📚 JpGraph Class Reference - Analisi Completta 2024

## 🎯 **Introduzione alla Documentazione JpGraph**

La documentazione ufficiale JpGraph Class Reference (https://jpgraph.net/download/manuals/classref/) è una risorsa estremamente dettagliata che copre tutte le classi principali, metodi disponibili e funzionalità avanzate della libreria grafica PHP.

## 📋 **Struttura della Documentazione**

### **1. Classi Principali**

#### **Graph Class**
La classe `Graph` è la classe base per tutti i grafici in JpGraph. Fornisce metodi per:
- Creazione e configurazione del contesto grafico
- Impostazione delle dimensioni e del formato
- Configurazione delle scale e degli assi
- Aggiunta di plot e elementi grafici

**Metodi Principali:**
```php
// Creazione istanza
$graph = new Graph(800, 600);

// Impostazione del formato
$graph->SetImgFormat('png');

// Configurazione delle scale
$graph->SetScale('textlin');

// Aggiunta di plot
$graph->Add($plot);

// Rendering del grafico
$graph->Stroke($filename);
```

#### **Plot Classes**
Le classi plot forniscono diversi tipi di grafici:

**LinePlot**
```php
$plot = new LinePlot($data);
$plot->SetColor('blue');
$plot->SetWeight(2);
```

**BarPlot**
```php
$plot = new BarPlot($data);
$plot->SetFillColor('lightblue');
$plot->SetShadow();
```

**PiePlot**
```php
$plot = new PiePlot($data);
$plot->SetCenter(0.5, 0.5);
$plot->SetSize(0.3);
```

#### **Scale Classes**
Le classi di scala gestiscono l'asse e le scale:

**TextScale**
```php
$graph->SetScale('textlin');
```

**LinearScale**
```php
$graph->SetScale('linlin');
```

**LogScale**
```php
$graph->SetScale('loglin');
```

### **2. Componenti Grafici**

#### **Axis Classes**
Gli assi sono configurati tramite classi specifiche:

**XAxis e YAxis**
```php
$graph->xaxis->SetColor('black');
$graph->yaxis->SetColor('black');

// Configurazione delle etichette
$graph->xaxis->SetTickLabels($labels);
```

#### **Title Classes**
I titoli sono gestiti da classi dedicate:

**Title**
```php
$graph->title->Set('Titolo del Grafico');
$graph->title->SetFont(FF_ARIAL, FS_BOLD, 12);
$graph->title->SetColor('darkblue');
```

#### **Legend Classes**
La legenda è configurata con classi specifiche:

**Legend**
```php
$plot->SetLegend('Serie 1');
$graph->legend->Pos(0.05, 0.5, 'right', 'center');
```

### **3. Funzionalità Avanzate**

#### **Image Map Generation**
JpGraph supporta la generazione di mappe immagine per grafici interattivi:

```php
$graph->SetImageMap();
$graph->Add($plot);
$graph->Stroke();
```

#### **Caching System**
Il sistema di caching ottimizza le performance:

```php
// Abilita caching
$graph->SetCache('cache_dir', 3600);

// Configura cache timeout
$graph->SetCacheTimeout(3600);
```

#### **Advanced Interpolation**
Supporto per interpolazione avanzata:

```php
$plot = new LinePlot($data);
$plot->SetWeight(2);
$plot->SetStepInterpolation(true);
```

## 📊 **Classi di Stile e Decorazione**

### **Font Classes**
Gestione dei font con classi specifiche:

**Font Configuration**
```php
$graph->title->SetFont(FF_ARIAL, FS_BOLD, 14);
$graph->xaxis->title->SetFont(FF_TIMES, FS_ITALIC, 12);
```

**Font Families**
- `FF_ARIAL` (15)
- `FF_COURIER` (10)
- `FF_TIMES` (12)
- `FF_VERDANA` (11)

**Font Styles**
- `FS_NORMAL` (9001)
- `FS_BOLD` (9002)
- `FS_ITALIC` (9003)
- `FS_BOLDITALIC` (9004)

### **Color Classes**
Gestione dei colori con classi specifiche:

**Color Configuration**
```php
$plot->SetColor('#FF0000');
$plot->SetFillColor('rgba(255, 0, 0, 0.5)');
```

**Color System**
- 400+ named colors disponibili
- Supporto per RGBA
- Sistema di colori personalizzabili

## 🔧 **Metodi di Configurazione Avanzati**

### **Background Configuration**
Configurazione dello sfondo e del layout:

```php
// Sfondo immagine
$graph->SetBackgroundImage('bg.jpg', BGIMG_FILLPLOT);

// Layout avanzato
$graph->SetMargin(60, 60, 60, 60);
$graph->SetFrame(true, 'black', 1);
```

### **Grid Configuration**
Configurazione della griglia:

```php
$graph->ygrid->Show();
$graph->ygrid->SetColor('gray@0.5');
$graph->xgrid->SetColor('lightgray');
```

### **Legend Configuration**
Configurazione avanzata della legenda:

```php
$graph->legend->SetFillColor('white');
$graph->legend->SetFrameWeight(1);
$graph->legend->SetFont(FF_FONT1, FS_NORMAL, 10);
```

## 📈 **Grafici Specializzati**

### **Area Charts**
Grafici a area riempita:

```php
$plot = new LinePlot($data);
$plot->SetFilled(true);
$plot->SetFillColor('lightblue@0.5');
```

### **Radar Charts**
Grafici radar per dati multi-dimensionali:

```php
$graph = new RadarGraph(400, 300);
$graph->SetScale('lin', 0, 100);
$plot = new RadarPlot($data);
```

### **Contour Charts**
Grafici di contorno per dati 3D:

```php
$graph = new ContourGraph(400, 300);
$graph->SetScale('lin');
$plot = new ContourPlot($data);
```

### **Stock Charts**
Grafici per dati finanziari:

```php
$graph = new StockGraph(400, 200);
$plot = new StockPlot($data);
```

## 🎨 **Personalizzazione Avanzata**

### **Custom Markers**
Marcatori personalizzati:

```php
$plot = new LinePlot($data);
$plot->mark->SetType(MARK_IMG_PUSHPIN, 'red', 1.0);
```

### **Custom Colors**
Colori personalizzati:

```php
$graph->SetColor('white');
$graph->SetMarginColor('lightgray');
```

### **Custom Fonts**
Caratteri personalizzati:

```php
$graph->title->SetFont(FF_FONT1, FS_BOLD, 14);
$graph->xaxis->title->SetFont(FF_FONT2, FS_ITALIC, 12);
```

## 📋 **Metodi di Rendering**

### **Rendering Methods**
Metodi per il rendering finale:

```php
// Rendering diretto
$graph->Stroke();

// Rendering con nome file
$graph->Stroke('chart.png');

// Rendering in buffer
$graph->Stroke(_IMG_HANDLER);

// Rendering in stringa
$graph->Stroke(_IMG_STRING);
```

### **Formati Supportati**
Formati di output supportati:

- **PNG** (predefinito)
- **JPEG**
- **GIF**
- **BMP**
- **SVG** (in alcune versioni)

## 🔍 **Debug e Testing**

### **Debug Methods**
Metodi per il debug:

```php
// Abilita debug
$graph->ShowFrame(true);

// Debug errori
$graph->SetErrorHandling(IMG_ERROR);
```

### **Testing Configuration**
Configurazione per testing:

```php
// Testing in memory
$graph->SetCache('', 0);

// Testing locale
$graph->SetImgFormat('png');
```

## 📚 **Esempi di Codice Avanzati**

### **Esempio Completo: Grafico a Linea**
```php
// Creazione del grafico
$graph = new Graph(800, 600);
$graph->SetScale('textlin');

// Configurazione del titolo
$graph->title->Set('Analisi Vendite Mensili');
$graph->title->SetFont(FF_ARIAL, FS_BOLD, 14);

// Configurazione degli assi
$graph->xaxis->title->Set('Mese');
$graph->yaxis->title->Set('Vendite (€)');

// Creazione del plot
$data = [12000, 19000, 3000, 5000, 27000];
$plot = new LinePlot($data);
$plot->SetColor('blue');
$plot->SetWeight(2);
$plot->SetFilled(true);
$plot->SetFillColor('lightblue@0.5');

// Aggiunta del plot
$graph->Add($plot);

// Rendering
$graph->Stroke();
```

### **Esempio Completo: Grafico a Barre**
```php
// Creazione del grafico
$graph = new Graph(800, 600);
$graph->SetScale('textlin');

// Configurazione del titolo
$graph->title->Set('Distribuzione Risposte');
$graph->title->SetFont(FF_ARIAL, FS_BOLD, 14);

// Configurazione degli assi
$graph->xaxis->title->Set('Risposte');
$graph->yaxis->title->Set('Frequenza');

// Creazione del plot
$data = [15, 25, 30, 20, 10];
$labels = ['Sì', 'No', 'Non so', 'In attesa', 'Altro'];
$plot = new BarPlot($data);
$plot->SetFillColor('lightblue');
$plot->SetShadow();

// Aggiunta delle etichette
$plot->SetLegend('Distribuzione');

// Aggiunta del plot
$graph->Add($plot);

// Rendering
$graph->Stroke();
```

## 🎯 **Best Practices**

### **1. Performance Optimization**
- Usare il caching per grafici complessi
- Ottimizzare le dimensioni delle immagini
- Limitare il numero di grafici in una pagina

### **2. Code Quality**
- Seguire i pattern di naming consistenti
- Documentare i metodi e le classi
- Usare tipi di ritorno espliciti

### **3. Error Handling**
- Implementare gestione errori robusta
- Validare i dati prima del rendering
- Loggare gli errori per debugging

### **4. Security**
- Validare sempre i dati di input
- Sanitizzare i nomi dei file
- Limitare l'accesso ai file generati

## 📖 **Riferimenti Ufficiali**

- **Documentazione Ufficiale**: https://jpgraph.net/download/manuals/classref/
- **Sito Ufficiale**: https://jpgraph.net/
- **API Reference**: https://jpgraph.net/doc/
- **FAQ**: https://jpgraph.net/doc/faq.html

## 🔄 **Integrazione con Quaeris**
## 🔄 **Integrazione con healthcare_app**

### **Pattern di Integrazione**
```php
// Pattern per generazione PDF con JpGraph
class JpGraphChartGenerator
{
    public function generateChartForPdf(Chart $chart, string $surveyId, string $fieldName, string $title): string
    {
        $data = SurveyResponse::getResponsesForSurvey($surveyId)
            ->select([
                DB::raw("{$fieldName} as answer"),
                DB::raw('COUNT(*) as count')
            ])
            ->whereNotNull($fieldName)
            ->groupBy($fieldName)
            ->orderBy('count', 'desc')
            ->limit(20)
            ->get();

        $graph = new \Graph($chart->width ?? 800, $chart->height ?? 400);
        $graph->SetScale('textlin');
        $graph->title->Set($title);

        $fontFamily = $this->mapFontFamily($chart->font_family);
        $fontStyle = $this->mapFontStyle($chart->font_style);
        $graph->title->SetFont($fontFamily, $fontStyle, $chart->font_size);

        $values = $data->pluck('count')->toArray();
        $labels = $data->pluck('answer')->toArray();
        $plot = $this->createPlot($chart->type, $values);
        $plot->SetFillColor($chart->list_color ?? '#3b82f6');

        if (!empty($labels)) {
            $graph->xaxis->SetTickLabels($labels);
            if (count($labels) > 5) {
                $graph->xaxis->SetLabelAngle(45);
            }
        }

        $graph->Add($plot);

        $filename = 'charts/' . $chart->id . '_' . time() . '.png';
        $fullPath = public_path($filename);

        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        $graph->Stroke($fullPath);

        return $filename;
    }
}
```

---

**
**Versione JpGraph:** 4.4.2
**Stato:** 📚 Completamente Analizzato e Documentato


<a id="migration-spatie-integration-881f39e36c"></a>

## Migration Spatie Activity Log Integration

Fonte `migration-spatie-integration.md` · stato draft

# Migration Spatie Activity Log Integration

## Gestione Tabella activity_log

Il modulo Activity utilizza Spatie Laravel Activity Log. La tabella `activity_log` è gestita dal pacchetto ma richiede adattamenti per UUID.

### ✅ Pattern Corretto per activity_log

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        // La tabella è creata dal pacchetto Spatie
        // Questa migrazione aggiorna solo i tipi colonna per UUID

        $this->tableUpdate(function (Blueprint $table): void {
            // Conversione causer_id da bigint a string(36) per UUID
            if ($this->hasColumn('causer_id') && $this->getColumnType('causer_id') === 'bigint') {
                $table->string('causer_id', 36)->nullable()->change();
            }

            // Conversione subject_id da bigint a string(36) per UUID
            if ($this->hasColumn('subject_id') && $this->getColumnType('subject_id') === 'bigint') {
                $table->string('subject_id', 36)->nullable()->change();
            }
        });
    }
};
```

### Verifica Tipo Colonna Prima della Conversione

Sempre verificare il tipo corrente prima di modificare:

```php
// ✅ CORRETTO - Verifica tipo prima di cambiare
if ($this->hasColumn('causer_id') && $this->getColumnType('causer_id') === 'bigint') {
    $table->string('causer_id', 36)->nullable()->change();
}

// ❌ ERRATO - Cambia senza verificare
$table->string('causer_id', 36)->nullable()->change(); // Può fallire se già string
```

### ❌ Anti-Pattern da Evitare

```php
// ❌ ERRATO - Usa Schema::connection() manualmente
Schema::connection('activity')->table('activity_log', function (Blueprint $table): void {
    $table->string('causer_id', 36)->nullable()->change();
});

// ❌ ERRATO - Implementa down()
public function down(): void {
    Schema::connection('activity')->table('activity_log', function (Blueprint $table): void {
        $table->unsignedBigInteger('causer_id')->nullable()->change();
    });
}

// ❌ ERRATO - Non verifica esistenza colonna
$table->string('causer_id', 36)->nullable()->change(); // Può fallire se colonna non esiste
```

### Gestione Connessioni

XotBaseMigration gestisce automaticamente:
- `Modules\Activity\Models\*` → connessione `'activity'`
- Metodo `getConn()` restituisce `Schema::connection('activity')`
- **NON serve** specificare manualmente la connessione

### Metodi Helper Utilizzati

| Metodo | Scopo | Esempio |
|--------|-------|---------|
| `hasColumn(string $column)` | Verifica esistenza colonna | `if ($this->hasColumn('causer_id'))` |
| `getColumnType(string $column)` | Ottiene tipo colonna | `$this->getColumnType('causer_id') === 'bigint'` |
| `tableUpdate(Closure $next)` | Aggiorna tabella esistente | `$this->tableUpdate(function ...)` |

### Integrazione con Spatie Activity Log

Il pacchetto Spatie crea la tabella con questa struttura:

```sql
CREATE TABLE activity_log (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    log_name VARCHAR(255),
    description TEXT,
    subject_type VARCHAR(255),
    subject_id BIGINT UNSIGNED,  -- Da convertire a string(36)
    causer_type VARCHAR(255),
    causer_id BIGINT UNSIGNED,   -- Da convertire a string(36)
    properties JSON,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

La nostra migrazione converte solo `causer_id` e `subject_id` per supportare UUID.

## Convenzione Naming Migrazioni

**IMPORTANTE**: Tutte le migrazioni DEVONO seguire il pattern:

```
YYYY_MM_DD_HHMMSS_create_{table_name}_table.php
```

Per activity_log, il nome corretto è `create_activity_log_table.php`, non `fix_causer_id_to_uuid.php`.

### Motivazione
- XotBaseMigration estrae il nome del modello dal nome file
- Pattern: `create_activity_log_table.php` → modello `ActivityLog`
- Coerenza con tutte le altre migrazioni del progetto

## Collegamenti

- [Spatie Laravel Activity Log](https://github.com/spatie/laravel-activitylog)
- [Xot Migration Philosophy](../../Xot/docs/migration-philosophy.md)
- [Root Migration Rules](../../../.windsurf/rules/migration-complete-rules.md)

*=======
*Ultimo aggiornamento: 2026-02-26*


<a id="model-classification-7fb745de86"></a>

## Activity Module - Model Classification

Fonte `model-classification.md`

# Activity Module - Model Classification

## Business-Relevant Models (Require Factories/Seeders)

### ✅ Core Business Entities
- **Activity** - User activity tracking
- **Snapshot** - System state snapshots
- **StoredEvent** - Event sourcing storage

## Base Classes (No Factories/Seeders Needed)

### ⚠️ Abstract Base Classes
- **BaseActivity** - Abstract base for activity models
- **BaseSnapshot** - Abstract base for snapshot models
- **BaseStoredEvent** - Abstract base for stored events

## Recommendations
- Only create factories/seeders for concrete business entities (Activity, Snapshot, StoredEvent)
- Base classes should not have factories as they're not instantiable
- Focus testing on the core business models


<a id="modelli-factory-seeder-analisi-1-317410cd0f"></a>

## Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, <nome progetto>, Xot

Fonte `modelli-factory-seeder-analisi-1.md`

Testo uguale o quasi a [Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, SaluteMo, Xot=======](#modelli-factory-seeder-analisi-b248e73702). Originale: `git cat-file -p 2626a1b3973609b69fd58a2a150b634a7ee93cad`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.

Righe presenti solo qui:


**Moduli di Supporto**

topic: modelli-factory-seeder-analisi-1
canonical: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-1.md
See canonical documentation: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-1.md
See canonical documentation: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-1.md
See canonical documentation: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-1.md
See canonical documentation: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-1.md


<a id="modelli-factory-seeder-analisi-b248e73702"></a>

## Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, SaluteMo, Xot=======

Fonte `modelli-factory-seeder-analisi.md`

# Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, SaluteMo, Xot=======
# Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, <nome progetto>, Xot

## Modulo Activity

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Activity** | ✅ ActivityFactory | ✅ ActivityDatabaseSeeder | Core - Log attività sistema |
| **Snapshot** | ✅ SnapshotFactory | ❌ | Core - Snapshot stati |
| **StoredEvent** | ✅ StoredEventFactory | ❌ | Core - Eventi archiviati |
| **BaseModel** | ❌ | ❌ | Abstract |
| **BaseActivity** | ❌ | ❌ | Abstract |
| **BaseSnapshot** | ❌ | ❌ | Abstract |
| **BaseStoredEvent** | ❌ | ❌ | Abstract |

### Modelli Obsoleti
- **BaseActivity.php.no** - 🗑️ File backup da rimuovere

### Seeder Mancanti
1. **SnapshotSeeder** - Per snapshot esempio
2. **StoredEventSeeder** - Per eventi archiviati

---

## Modulo Gdpr

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Consent** | ✅ ConsentFactory | ✅ GdprDatabaseSeeder | Core - Consensi GDPR |
| **Event** | ✅ EventFactory | ❌ | Core - Eventi privacy |
| **Profile** | ✅ ProfileFactory | ❌ | Core - Profili privacy |
| **Treatment** | ✅ TreatmentFactory | ❌ | Core - Trattamenti dati |
| **BaseModel** | ❌ | ❌ | Abstract |
| **BasePivot** | ❌ | ❌ | Abstract |
| **BaseMorphPivot** | ❌ | ❌ | Abstract |

### Seeder Mancanti
1. **EventSeeder** - Per eventi privacy
2. **ProfileSeeder** - Per profili privacy
3. **TreatmentSeeder** - Per trattamenti dati

---

## Modulo Tenant

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Domain** | ✅ DomainFactory | ✅ TenantDatabaseSeeder | Core - Domini tenant |
| **BaseModel** | ❌ | ❌ | Abstract |
| **BaseModelJsons** | ❌ | ❌ | Abstract |

### Modelli Obsoleti
- **tenant.php.no** - 🗑️ File disabilitato
- **Tenant.php.no** - 🗑️ File disabilitato

### Seeder Mancanti
Nessuno - Modulo minimale con solo Domain

---

## Modulo UI

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| Nessun modello presente | - | - | Modulo solo componenti UI |

### Note
Il modulo UI contiene solo componenti Blade e risorse frontend, nessun modello Eloquent.

---

## Modulo SaluteMo=======
## Modulo <nome progetto>

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract |
| **BasePivot** | ❌ | ❌ | Abstract |

### Modelli Obsoleti
- **Patient.php.old** - 🗑️ Paziente specifico Modena (obsoleto)

### Factory Obsolete
- **PatientFactory.php.old** - 🗑️ Da rimuovere

### Seeder Obsoleti
- **PatientSeeder.php.old** - 🗑️ Da rimuovere
- **SaluteMoDatabaseSeeder.php** - ✅ Mantiene struttura=======
- **<nome progetto>DatabaseSeeder.php** - ✅ Mantiene struttura

### Note
Modulo specifico per Modena, attualmente non utilizzato attivamente.

---

## Modulo Xot

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Cache** | ✅ CacheFactory | ✅ XotDatabaseSeeder | System - Cache sistema |
| **CacheLock** | ✅ CacheLockFactory | ❌ | System - Lock cache |
| **Extra** | ✅ ExtraFactory | ❌ | System - Metadati extra |
| **Feed** | ✅ FeedFactory | ❌ | System - Feed RSS |
| **HealthCheckResultHistoryItem** | ✅ HealthCheckResultHistoryItemFactory | ❌ | System - Health check |
| **InformationSchemaTable** | ✅ InformationSchemaTableFactory | ❌ | System - Schema DB |
| **Log** | ✅ LogFactory | ❌ | System - Log sistema |
| **Module** | ✅ ModuleFactory | ❌ | System - Moduli |
| **PulseAggregate** | ✅ PulseAggregateFactory | ❌ | System - Metriche Pulse |
| **PulseEntry** | ✅ PulseEntryFactory | ❌ | System - Entry Pulse |
| **PulseValue** | ✅ PulseValueFactory | ❌ | System - Valori Pulse |
| **Session** | ✅ SessionFactory | ❌ | System - Sessioni |

### Modelli Base
- **BaseModel** - Abstract base
- **XotBaseModel** - Abstract base Xot
- **XotBaseUuidModel** - Abstract base UUID
- **BaseComment** - Abstract commenti
- **BaseExtra** - Abstract metadati
- **BaseMorphPivot** - Abstract pivot
- **BaseRating** - Abstract rating
- **BaseRatingMorph** - Abstract rating morph
- **BaseTreeModel** - Abstract tree

### Seeder Mancanti
1. **CacheLockSeeder** - Per lock cache
2. **ExtraSeeder** - Per metadati
3. **FeedSeeder** - Per feed RSS
4. **HealthCheckSeeder** - Per health check
5. **LogSeeder** - Per log sistema
6. **ModuleSeeder** - Per moduli
7. **PulseSeeder** - Per metriche Pulse
8. **SessionSeeder** - Per sessioni

---

## Riepilogo Generale

### Totale Modelli Analizzati
- **SaluteOra**: 20 modelli attivi, 7 obsoleti=======
- ****: 20 modelli attivi, 7 obsoleti
- **User**: 35+ modelli attivi
- **Geo**: 12 modelli attivi, 1 obsoleto
- **Media**: 4 modelli attivi
- **Notify**: 10 modelli attivi, 4 file backup
- **Job**: 15 modelli attivi, 2 disabilitati
- **Lang**: 6 modelli, 2 file backup
- **Cms**: 9 modelli
- **Activity**: 6 modelli, 1 backup
- **Gdpr**: 7 modelli
- **Tenant**: 3 modelli, 2 obsoleti
- **UI**: 0 modelli (solo componenti)
- **SaluteMo**: 2 modelli base, 1 obsoleto=======
- **<nome progetto>**: 2 modelli base, 1 obsoleto
- **Xot**: 12+ modelli sistema, molti base abstract

### Factory Coverage
- **✅ Completa**: Tutti i modelli attivi hanno factory
- **❌ Mancanti**: Nessuna factory mancante per modelli concreti

### Seeder Coverage
- **✅ Parziale**: Molti seeder principali presenti
- **❌ Mancanti**: ~50 seeder da creare per copertura completa

### Azioni Prioritarie
1. **Pulizia file obsoleti**: ~15 file .old, .no, .up, .fixed da rimuovere
2. **Creazione seeder mancanti**: ~50 seeder da implementare
3. **Validazione PHPStan**: Tutti i file factory livello 9
4. **Documentazione**: Aggiornare documentazione moduli

### Moduli Critici per Business Logic
1. **SaluteOra** - Core sanitario ✅ Completo
2. **User** - Autenticazione ✅ Completo  =======
1. **** - Core sanitario ✅ Completo
2. **User** - Autenticazione ✅ Completo
3. **Notify** - Comunicazioni ✅ Completo
4. **Media** - File management ✅ Completo
5. **Geo** - Localizzazione ✅ Completo

### Moduli di Supporto
1. **Job** - Processing asincrono ✅ Completo
2. **Lang** - Traduzioni ✅ Completo
3. **Cms** - Contenuti ✅ Completo
4. **Activity** - Audit trail ✅ Completo
5. **Gdpr** - Compliance privacy ✅ Completo
6. **Xot** - Framework base ✅ Completo

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa sistema SaluteOra: 150+ modelli, 14 moduli**Analisi completa sistema : 150+ modelli, 14 moduli*
# Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, <nome progetto>, Xot

## Modulo Activity

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Activity** | ✅ ActivityFactory | ✅ ActivityDatabaseSeeder | Core - Log attività sistema |
| **Snapshot** | ✅ SnapshotFactory | ❌ | Core - Snapshot stati |
| **StoredEvent** | ✅ StoredEventFactory | ❌ | Core - Eventi archiviati |
| **BaseModel** | ❌ | ❌ | Abstract |
| **BaseActivity** | ❌ | ❌ | Abstract |
| **BaseSnapshot** | ❌ | ❌ | Abstract |
| **BaseStoredEvent** | ❌ | ❌ | Abstract |

### Modelli Obsoleti
- **BaseActivity.php.no** - 🗑️ File backup da rimuovere

### Seeder Mancanti
1. **SnapshotSeeder** - Per snapshot esempio
2. **StoredEventSeeder** - Per eventi archiviati

---

## Modulo Gdpr

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Consent** | ✅ ConsentFactory | ✅ GdprDatabaseSeeder | Core - Consensi GDPR |
| **Event** | ✅ EventFactory | ❌ | Core - Eventi privacy |
| **Profile** | ✅ ProfileFactory | ❌ | Core - Profili privacy |
| **Treatment** | ✅ TreatmentFactory | ❌ | Core - Trattamenti dati |
| **BaseModel** | ❌ | ❌ | Abstract |
| **BasePivot** | ❌ | ❌ | Abstract |
| **BaseMorphPivot** | ❌ | ❌ | Abstract |

### Seeder Mancanti
1. **EventSeeder** - Per eventi privacy
2. **ProfileSeeder** - Per profili privacy
3. **TreatmentSeeder** - Per trattamenti dati

---

## Modulo Tenant

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Domain** | ✅ DomainFactory | ✅ TenantDatabaseSeeder | Core - Domini tenant |
| **BaseModel** | ❌ | ❌ | Abstract |
| **BaseModelJsons** | ❌ | ❌ | Abstract |

### Modelli Obsoleti
- **tenant.php.no** - 🗑️ File disabilitato
- **Tenant.php.no** - 🗑️ File disabilitato

### Seeder Mancanti
Nessuno - Modulo minimale con solo Domain

---

## Modulo UI

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| Nessun modello presente | - | - | Modulo solo componenti UI |

### Note
Il modulo UI contiene solo componenti Blade e risorse frontend, nessun modello Eloquent.

---

## Modulo <nome progetto>

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract |
| **BasePivot** | ❌ | ❌ | Abstract |

### Modelli Obsoleti
- **Patient.php.old** - 🗑️ Paziente specifico Modena (obsoleto)

### Factory Obsolete
- **PatientFactory.php.old** - 🗑️ Da rimuovere

### Seeder Obsoleti
- **PatientSeeder.php.old** - 🗑️ Da rimuovere
- **<nome progetto>DatabaseSeeder.php** - ✅ Mantiene struttura

### Note
Modulo specifico per Modena, attualmente non utilizzato attivamente.

---

## Modulo Xot

### Modelli Attivi e Business Logic
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Cache** | ✅ CacheFactory | ✅ XotDatabaseSeeder | System - Cache sistema |
| **CacheLock** | ✅ CacheLockFactory | ❌ | System - Lock cache |
| **Extra** | ✅ ExtraFactory | ❌ | System - Metadati extra |
| **Feed** | ✅ FeedFactory | ❌ | System - Feed RSS |
| **HealthCheckResultHistoryItem** | ✅ HealthCheckResultHistoryItemFactory | ❌ | System - Health check |
| **InformationSchemaTable** | ✅ InformationSchemaTableFactory | ❌ | System - Schema DB |
| **Log** | ✅ LogFactory | ❌ | System - Log sistema |
| **Module** | ✅ ModuleFactory | ❌ | System - Moduli |
| **PulseAggregate** | ✅ PulseAggregateFactory | ❌ | System - Metriche Pulse |
| **PulseEntry** | ✅ PulseEntryFactory | ❌ | System - Entry Pulse |
| **PulseValue** | ✅ PulseValueFactory | ❌ | System - Valori Pulse |
| **Session** | ✅ SessionFactory | ❌ | System - Sessioni |

### Modelli Base
- **BaseModel** - Abstract base
- **XotBaseModel** - Abstract base Xot
- **XotBaseUuidModel** - Abstract base UUID
- **BaseComment** - Abstract commenti
- **BaseExtra** - Abstract metadati
- **BaseMorphPivot** - Abstract pivot
- **BaseRating** - Abstract rating
- **BaseRatingMorph** - Abstract rating morph
- **BaseTreeModel** - Abstract tree

### Seeder Mancanti
1. **CacheLockSeeder** - Per lock cache
2. **ExtraSeeder** - Per metadati
3. **FeedSeeder** - Per feed RSS
4. **HealthCheckSeeder** - Per health check
5. **LogSeeder** - Per log sistema
6. **ModuleSeeder** - Per moduli
7. **PulseSeeder** - Per metriche Pulse
8. **SessionSeeder** - Per sessioni

---

## Riepilogo Generale

### Totale Modelli Analizzati
- **<nome progetto>**: 20 modelli attivi, 7 obsoleti
- **User**: 35+ modelli attivi
- **Geo**: 12 modelli attivi, 1 obsoleto
- **Media**: 4 modelli attivi
- **Notify**: 10 modelli attivi, 4 file backup
- **Job**: 15 modelli attivi, 2 disabilitati
- **Lang**: 6 modelli, 2 file backup
- **Cms**: 9 modelli
- **Activity**: 6 modelli, 1 backup
- **Gdpr**: 7 modelli
- **Tenant**: 3 modelli, 2 obsoleti
- **UI**: 0 modelli (solo componenti)
- **<nome progetto>**: 2 modelli base, 1 obsoleto
- **Xot**: 12+ modelli sistema, molti base abstract

### Factory Coverage
- **✅ Completa**: Tutti i modelli attivi hanno factory
- **❌ Mancanti**: Nessuna factory mancante per modelli concreti

### Seeder Coverage
- **✅ Parziale**: Molti seeder principali presenti
- **❌ Mancanti**: ~50 seeder da creare per copertura completa

### Azioni Prioritarie
1. **Pulizia file obsoleti**: ~15 file .old, .no, .up, .fixed da rimuovere
2. **Creazione seeder mancanti**: ~50 seeder da implementare
3. **Validazione PHPStan**: Tutti i file factory livello 9
4. **Documentazione**: Aggiornare documentazione moduli

### Moduli Critici per Business Logic
1. **<nome progetto>** - Core sanitario ✅ Completo
2. **User** - Autenticazione ✅ Completo
3. **Notify** - Comunicazioni ✅ Completo
4. **Media** - File management ✅ Completo
5. **Geo** - Localizzazione ✅ Completo

### Moduli di Supporto
1. **Job** - Processing asincrono ✅ Completo
2. **Lang** - Traduzioni ✅ Completo
3. **Cms** - Contenuti ✅ Completo
4. **Activity** - Audit trail ✅ Completo
5. **Gdpr** - Compliance privacy ✅ Completo
6. **Xot** - Framework base ✅ Completo

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa sistema <nome progetto>: 150+ modelli, 14 moduli*


<a id="modelli-factory-seeder-analisi-c46c4fa77f"></a>

## Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, SaluteMo, Xot

Fonte `modelli_factory_seeder_analisi.md`

Testo uguale o quasi a [Analisi Modelli, Factory e Seeder - Moduli Activity, Gdpr, Tenant, UI, SaluteMo, Xot=======](#modelli-factory-seeder-analisi-b248e73702). Originale: `git cat-file -p 6b037a02d36e7ae4b23989ddf348253b3977c777`.

Righe presenti solo qui:


**Moduli di Supporto**

*Analisi completa sistema SaluteOra: 150+ modelli, 14 moduli*


<a id="models-analysis-fc6afa5bd5"></a>

## Models Analysis - Activity Module

Fonte `models-analysis.md`

# Models Analysis - Activity Module

## Factory e Seeder Status

### Models con Factory ✅ (3/7)
- Activity - ActivityFactory
- Snapshot - SnapshotFactory
- StoredEvent - StoredEventFactory

### Models senza Factory ❌ (4/7)
- BaseActivity - Abstract base class (no factory needed)
- BaseModel - Abstract base class (no factory needed)
- BaseSnapshot - Abstract base class (no factory needed)
- BaseStoredEvent - Abstract base class (no factory needed)

### Seeders Status ✅ (1)
- ActivityDatabaseSeeder - Main seeder for module

## Models Business Logic Analysis

### 🟢 Core Business Models (USEFUL for auditing)

#### Event Sourcing & Auditing
1. **Activity** - User activity logging (extends Spatie ActivityLog)
2. **StoredEvent** - Event sourcing storage
3. **Snapshot** - Event sourcing snapshots

### 🔴 Non-Business Models (Infrastructure/Base Classes)
1. **BaseActivity** - Abstract base extending Spatie Activity (no factory needed)
2. **BaseModel** - Abstract base class (no factory needed)
3. **BaseSnapshot** - Abstract base extending Spatie Snapshot (no factory needed)
4. **BaseStoredEvent** - Abstract base extending Spatie StoredEvent (no factory needed)

## Recommendations

### ✅ Complete Factory Coverage for Business Models
All concrete business models have factories. Abstract base classes correctly do NOT have factories.

### Model Purpose
- **Activity**: Tracks user actions for auditing (who did what, when)
- **StoredEvent**: Supports event sourcing architecture
- **Snapshot**: Optimization for event sourcing (periodic state snapshots)

### Business Value
- **Compliance**: Medical applications require audit trails
- **Debugging**: Track user actions for support
- **Analytics**: Understand user behavior patterns
- **Event Sourcing**: Support advanced architecture patterns

## Usage in Healthcare Application

### Audit Requirements
- Track all patient data modifications
- Log appointment changes
- Record report access/modifications
- Monitor admin actions

### Event Sourcing Benefits
- Complete history of all changes
- Ability to replay events
- Support for CQRS patterns
- Compliance with medical data regulations

## Testing Strategy
Factories enable testing of:
- Activity logging functionality
- Event sourcing workflows
- Audit trail generation
- Performance under load

## Notes
- **Compliance Ready**: Essential for healthcare data regulations
- **Spatie Integration**: Leverages well-tested packages
- **Event Sourcing Support**: Advanced architecture capability
- **Proper Abstraction**: Base classes provide clean extension points


<a id="models-factory-seeder-analysis-54cbe33bc4"></a>

## Analisi Modelli, Factory e Seeder - Modulo Activity

Fonte `models-factory-seeder-analysis.md`

# Analisi Modelli, Factory e Seeder - Modulo Activity

## Riepilogo Modelli

### Modelli Presenti
1. **Activity** - Estende `Spatie\Activitylog\Models\Activity`
2. **StoredEvent** - Estende `Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent`
3. **Snapshot** - Estende `BaseSnapshot`

### Factory Presenti
- ✅ **ActivityFactory** - Presente
- ✅ **StoredEventFactory** - Presente
- ✅ **SnapshotFactory** - Presente

### Seeder Presenti
- ✅ **ActivityDatabaseSeeder** - Seeder principale del modulo

## Stato di Completezza

| Modello | Factory | Seeder Specifico | Utilizzo Business Logic |
|---------|---------|------------------|------------------------|
| Activity | ✅ | ❌ | ✅ Alto |
| StoredEvent | ✅ | ❌ | ✅ Alto |
| Snapshot | ✅ | ❌ | ✅ Alto |

## Analisi Utilizzo Business Logic

### Modelli Attivamente Utilizzati

#### 1. Activity
- **Utilizzo**: Alto - Logging delle attività di sistema
- **Business Logic**: Tracciamento delle azioni utente, audit trail
- **Integrazione**: Utilizzato da Spatie ActivityLog package
- **Necessità**: CRITICA per compliance e audit

#### 2. StoredEvent
- **Utilizzo**: Alto - Event Sourcing
- **Business Logic**: Persistenza eventi per ricostruzione stato
- **Integrazione**: Utilizzato da Spatie Event Sourcing package
- **Necessità**: CRITICA per architettura event-driven

#### 3. Snapshot
- **Utilizzo**: Alto - Ottimizzazione performance Event Sourcing
- **Business Logic**: Cache dello stato degli aggregati
- **Integrazione**: Supporto per Event Sourcing
- **Necessità**: IMPORTANTE per performance

## Raccomandazioni

### Factory e Seeder Mancanti
- **Nessuna factory mancante** - Tutte le factory sono presenti
- **Seeder specifici**: Considerare creazione di seeder separati per ogni modello se necessario per testing

### Modelli da Mantenere
- **Tutti i modelli sono essenziali** per il funzionamento del sistema
- Nessun modello può essere considerato inutilizzato
- Tutti supportano funzionalità critiche di sistema

### Note Tecniche
- I modelli utilizzano connessione database separata ('activity')
- Tutti i modelli estendono classi base appropriate
- PHPDoc completo e tipizzazione corretta

## Stato Generale: ✅ COMPLETO

Il modulo Activity è completamente configurato con tutte le factory necessarie e tutti i modelli sono attivamente utilizzati nella business logic del sistema.

---
*Ultimo aggiornamento: 2025-01-06*
*Analizzato da: Sistema di analisi automatica moduli*


<a id="nestedset-migration-best-practices-fa92d045a3"></a>

## NestedSet Migration Best Practices - Activity Module

Fonte `nestedset-migration-best-practices.md` · stato draft

# NestedSet Migration Best Practices - Activity Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo Activity utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Activity Categories

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Activity\Models\ActivityCategory::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi specifici per Activity
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('color')->default('#6b7280');

            // NestedSet per gerarchia categorie
            NestedSet::columns($table);

            // Campi specifici del modulo
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            if (!$this->hasColumn('metadata')) {
                $table->json('metadata')->nullable()->comment('Dati aggiuntivi per la categoria');
            }

            $this->updateTimestamps($table, true);
        });
    }
};
```

## Pattern per Activity Types

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Activity\Models\ActivityType::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi per tipi di attività
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia tipi
            NestedSet::columns($table);

            // Configurazioni per tipi
            $table->json('settings')->nullable();
            $table->boolean('requires_approval')->default(false);
            $table->boolean('is_system')->default(false);

            $table->timestamps();
        });
    }
};
```

## Pattern per Workflow States

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Activity\Models\WorkflowState::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi per stati workflow
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia stati
            NestedSet::columns($table);

            // Configurazioni workflow
            $table->json('transitions')->nullable()->comment('Transizioni possibili da questo stato');
            $table->boolean('is_final')->default(false);
            $table->boolean('is_initial')->default(false);

            $table->timestamps();
        });
    }
};
```

## Integrazione con Modelli Activity

```php
<?php

namespace Modules\Activity\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class ActivityCategory extends Model
{
    use NodeTrait;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'is_active',
        'sort_order',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Scopes specifici per Activity
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
```

## Best Practices Specifiche per Activity

### 1. Nomenclatura Coerente

- `ActivityCategory`: Categorizzazione gerarchica delle attività
- `ActivityType`: Tipi di attività con ereditarietà
- `WorkflowState`: Stati workflow con transizioni

### 2. Metadata Flessibili

```php
// Esempio di metadata per ActivityCategory
$metadata = [
    'default_duration' => 60, // minuti
    'required_skills' => ['skill1', 'skill2'],
    'notification_settings' => [
        'email' => true,
        'sms' => false
    ]
];
```

### 3. Indici per Performance

```php
// Indici specifici per query Activity
$table->index(['parent_id', 'is_active']);
$table->index(['slug', 'is_active']);
$table->index('sort_order');
```

## Riferimenti

- [Documentazione principale](/docs/migration/nestedset-best-practices.md)
- [Activity Module Architecture](/docs/architecture/activity-module.md)

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
### NestedSet Migration Best Practices — DOCUMENTO LEGACY
> **ATTENZIONE**: Questo documento è **legacy**. Il progetto ha completato la migrazione
> da `kalnoy/nestedset` a `staudenmeir/laravel-adjacency-list` (marzo 2026).
> Il pacchetto `kalnoy/nestedset` è stato **rimosso** dal progetto.
#### Documento Aggiornato
Per le best practices attuali sulle strutture ad albero, consultare:
- **[Adjacency List Migration — Filosofia Completa](../../../../Xot/docs/adjacency-list-migration.md)**
- **[Adjacency List Best Practices](../../../../Xot/docs/best-practices/adjacency-list-best-practices.md)**
- **[BaseTreeModel Documentation](../../../../Xot/docs/models/base-tree-model.md)**
#### Regola Attuale
Per tutti i nuovi modelli ad albero:
use Modules\Xot\Models\BaseTreeModel;
class MyTreeModel extends BaseTreeModel
    // Tutto il tree functionality è ereditato automaticamente
**NON usare** `NodeTrait`, `NestedSet::columns()`, o colonne `_lft`/`_rgt`.
#### Cronologia
- **Pre-2025**: Progetto usava `kalnoy/nestedset`
- **2025**: Migrazione progressiva a `staudenmeir/laravel-adjacency-list`
- **2026-03**: Rimozione completa di `kalnoy/nestedset`
*Ultimo aggiornamento: marzo 2026*
~~~~~~

</details>


<a id="on-demand-pattern-1df90351a0"></a>

## On-Demand Pattern — Module **Activity**

Fonte `on-demand-pattern.md` · stato draft

Testo uguale o quasi a [On-Demand Pattern — Module Activity](#on-demand-pattern-f9bad3ffd7). Originale: `git cat-file -p 0cd1fddefb214797e25c8458e89a98cd2fa96527`.


<a id="queueable-actions-c2ff2aa791"></a>

## Queueable Actions — Activity Module Doctrine

Fonte `queueable-actions.md` · stato draft

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

#### Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern — no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

#### Example

```php
<?php

declare(strict_types=1);

namespace Modules\Activity\Actions;

use Spatie\QueueableAction\QueueableAction;

class DoSomethingAction
{
    use QueueableAction;

    public function execute(): void
    {
        // business logic
    }
}
```

#### Calling Convention

```php
app(DoSomethingAction::class)->execute();
```

#### Verification

After every change:

```bash
cd laravel
php -d memory_limit=2048M vendor/bin/phpstan analyse Modules/Activity --no-progress
vendor/bin/pint Modules/Activity/app/Actions
```


<a id="karpathy-llm-wiki-pattern-0d745c535b"></a>

## Karpathy LLM Wiki Pattern

Fonte `raw/articles/karpathy-llm-wiki-pattern.md`

# Karpathy LLM Wiki Pattern

**Source:** Andrej Karpathy's GitHub gist and social media posts
**Date:** 2026-04-07
**Type:** Architecture Pattern

## Summary

Andrej Karpathy shared a simple but powerful pattern for maintaining LLM knowledge: a `raw/` folder for unorganized source material and a `wiki/` folder where the LLM synthesizes structured markdown. This eliminates the need for vector databases at moderate scale (~100-500 sources).

## Core Insight

> "The raw folder has one rule: nothing in it needs to be organized. You throw things in, and the LLM organizes them later."

### Why This Works

1. **Humans are bad at organizing**: we drop files, forget to categorize
2. **LLMs are great at synthesizing**: they can read chaos and create structure
3. **Git handles versioning**: no need for complex databases
4. **Markdown is universal**: portable, readable, LLM-friendly

## Three Operations

### 1. Ingest
- Drop raw file in `raw/`
- Tell LLM: "Ingest docs/raw/articles/{filename}"
- LLM reads, synthesizes wiki pages, updates index

### 2. Query
- Ask LLM: "Based on the wiki, {question}"
- LLM reads index, finds relevant pages, synthesizes answer
- High-value insights get filed as new wiki pages

### 3. Lint
- Tell LLM: "Lint the wiki: find contradictions and orphans"
- LLM scans for broken links, missing concepts, contradictions
- Maintains knowledge quality over time

## Application to PTVX

This pattern is perfect for PTVX because:

- **35 modules** with scattered documentation
- **Multiple AI agents** working simultaneously
- **Cross-project reuse**: knowledge must be portable
- **Long-term maintenance**: git tracks knowledge evolution

## Implementation

Each module gets:
```
docs/
├── wiki/          # LLM-owned knowledge
│   ├── index.md   # Content catalog
│   ├── log.md     # Activity log
│   ├── concepts/  # Synthesized topics
│   ├── entities/  # Named things (models, people)
│   ├── sources/   # Raw file summaries
│   └── comparisons/ # Analyses
├── raw/           # Human-owned chaos
│   ├── articles/
│   ├── papers/
│   ├── code-examples/
│   └── decisions/
└── schema.md      # Rules for this module
```

## Tools

- **qmd**: Local markdown search engine (Shopify CEO)
  - Hybrid search: BM25 + vector + LLM re-ranking
  - On-device via node-llama-cpp
  - MCP server for AI agent integration
- **Git**: Version control for knowledge
- **Obsidian**: Optional visual interface

## Performance

- Direct file reading handles ~200k tokens per session
- qmd kicks in at ~100 sources per module
- MCP servers allow parallel queries across modules
- No vector database needed until 1000+ sources

---

**Tags:** #knowledge-management #llm #architecture #karpathy #documentation
**Related:** [[docs/wiki/overview.md]], [[docs/llm-wiki-architecture.md]]


<a id="support-to-actions-migration-4c45c2463c"></a>

## Migration: Support → Actions

Fonte `support-to-actions-migration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Migration: Support → Actions"
type: note
status: done
updated: 2026-10-22
tags: [docs, activity]
qmd: "migration: support → actions activity"
~~~

</details>

# Migration: Support → Actions

**Module:** Activity
**Date:** 2026-07-13
**Scope:** convert `app/Support/ActivityLogSchema.php` to a QueueableAction.

## Why

The project architecture forbids a Service/Support layer. Business logic must live in `app/Actions/*` as single-purpose, queueable actions.

## What changed

### Removed
- `app/Support/ActivityLogSchema.php`
- `tests/Unit/Support/ActivityLogSchemaTest.php`
- `app/Actions/IsActivityLogSchemaWritableAction.php` (moved to sub-folder)

### Created / moved
- `app/Actions/Schema/IsActivityLogSchemaWritableAction.php`
  - Uses `Spatie\QueueableAction\QueueableAction`.
  - Single public method: `execute(): bool`.
  - Called via `app(IsActivityLogSchemaWritableAction::class)->execute()`.

### Updated
- `tests/Unit/Actions/IsActivityLogSchemaWritableActionTest.php` — namespace updated.
- `Modules/User/app/Filament/Widgets/Auth/RegisterWidget.php` — `use` statement updated to `Modules\Activity\Actions\Schema\IsActivityLogSchemaWritableAction`.

## Verification

```bash
# PHPStan (all Modules)
cd /var/www/_bases/base_fixcity_fila5/laravel
php -d memory_limit=2048M ./vendor/bin/phpstan analyse Modules --no-progress
# [OK] No errors

# Pest (specific test)
php vendor/bin/pest Modules/Activity/tests/Unit/Actions/IsActivityLogSchemaWritableActionTest.php
# Tests: 1 passed
```

## Pattern for future conversions

1. Move the static helper method into an Action class under `app/Actions/<Context>/`.
2. Add `use QueueableAction;`.
3. Rename the entry method to `execute(...)`.
4. Replace static calls with `app(<Action>::class)->execute(...)`.
5. Delete the old Support file and its test.
6. Update every `use` statement and call site.


<a id="third-party-model-patterns-87f4543169"></a>

## Activity Module - Third-Party Model Patterns

Fonte `third-party-model-patterns.md`

# Activity Module - Third-Party Model Patterns

## Spatie Package Integration

### Current Implementation

The Activity module integrates with multiple Spatie packages through direct model extension:

```php
// ✅ CORRECT - Direct Spatie model extension
class Activity extends SpatieActivity
{
    protected $connection = 'activity';
    use HasXotFactory;
}

class StoredEvent extends SpatieStoredEvent
{
    protected $connection = 'activity';
    use HasFactory;
}

class Snapshot extends SpatieSnapshot
{
    protected $connection = 'activity';
}
```

### Package Ecosystem

| Model | Spatie Package | Purpose |
|-------|----------------|---------|
| **Activity** | `spatie/laravel-activitylog` | Comprehensive activity logging |
| **StoredEvent** | `spatie/laravel-event-sourcing` | Event-driven architecture |
| **Snapshot** | `spatie/laravel-event-sourcing` | Event state snapshots |

## Implementation Details

### Activity Model

**File**: `Modules/Activity/app/Models/Activity.php`

```php
class Activity extends SpatieActivity
{
    use HasXotFactory;

    protected $connection = 'activity';

    protected $fillable = [
        'id',
        'log_name',
        'description',
        'subject_type',
        'event',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties',
        'batch_uuid',
        'created_at',
        'updated_at',
    ];
}
```

**Importante**: non ridefinire `$table` nel modello Activity. Il nome della tabella è gestito da Spatie tramite `config('activitylog.table_name')` (vedi `config/activitylog.php` e `config/local/<tenant>/activitylog.php`). Se serve cambiare tabella, farlo via configurazione, non nel modello.
### StoredEvent Model

**File**: `Modules/Activity/app/Models/StoredEvent.php`

```php
class StoredEvent extends SpatieStoredEvent
{
    use HasFactory;

    protected $connection = 'activity';
    protected $table = 'stored_events';

    protected $fillable = [
        'id',
        'aggregate_uuid',
        'aggregate_version',
        'event_version',
        'event_class',
        'event_properties',
        'meta_data',
        'created_at',
        'updated_by',
        'created_by',
    ];
}
```

### Snapshot Model

**File**: `Modules/Activity/app/Models/Snapshot.php`

```php
class Snapshot extends SpatieSnapshot
{
    protected $connection = 'activity';
}
```

## Laraxot Enhancements

### Connection Isolation

```php
protected $connection = 'activity';
```

Benefits:
- **Performance**: Isolated activity database
- **Scalability**: Separate activity storage
- **Maintenance**: Independent backup and recovery

### Factory Integration

```php
use HasXotFactory;  // Laraxot factory system
use HasFactory;     // Laravel factory system
```

### Extended Fields

**StoredEvent extensions**:
- `updated_by`: Audit tracking
- `created_by`: Audit tracking

## Package Architecture Integration

### ActivityLog Package

Spatie's ActivityLog provides:
- **Automatic Logging**: Model event logging
- **Causer Tracking**: User action tracking
- **Property Changes**: Before/after state tracking
- **Batch Operations**: Grouped activity logging

### EventSourcing Package

Spatie's EventSourcing provides:
- **Event Storage**: Immutable event storage
- **Aggregate Roots**: Domain-driven design patterns
- **Projections**: Event projection system
- **Snapshots**: Performance optimization

## Configuration

### Database Schema

Migrations follow Spatie's table structure:

```php
// Activity table (spatie/laravel-activitylog)
$this->tableCreate(function (Blueprint $table) {
    $table->id();
    $table->string('log_name')->nullable();
    $table->text('description');
    $table->nullableMorphs('subject');
    $table->nullableMorphs('causer');
    $table->json('properties')->nullable();
    $table->uuid('batch_uuid')->nullable();
    $table->string('event')->nullable();
    $table->timestamps();
});

// StoredEvent table (spatie/laravel-event-sourcing)
$this->tableCreate(function (Blueprint $table) {
    $table->id();
    $table->uuid('aggregate_uuid')->nullable();
    $table->unsignedInteger('aggregate_version')->nullable();
    $table->unsignedInteger('event_version')->default(1);
    $table->string('event_class');
    $table->json('event_properties');
    $table->json('meta_data');
    $table->timestamps();
});
```

## Testing Strategy

### Package Functionality Tests

```php
// Test Spatie activity logging
public function test_activity_logging(): void
{
    $user = User::factory()->create();

    activity()
        ->causedBy($user)
        ->log('User created');

    $this->assertDatabaseHas('activity_log', [
        'description' => 'User created',
        'causer_type' => User::class,
        'causer_id' => $user->id,
    ]);
}
```

### Event Sourcing Tests

```php
// Test event sourcing functionality
public function test_event_storage(): void
{
    $event = new TestEvent(['data' => 'test']);

    StoredEvent::create([
        'event_class' => TestEvent::class,
        'event_properties' => ['data' => 'test'],
        'aggregate_uuid' => 'test-uuid',
        'aggregate_version' => 1,
    ]);

    $this->assertCount(1, StoredEvent::all());
}
```

## Best Practices

### ✅ DO

- Extend Spatie models directly
- Use `activity` database connection
- Follow Spatie's table naming conventions
- Test package integration thoroughly
- Document package-specific features

### ❌ DON'T

- Modify Spatie's core table structure
- Break package update compatibility
- Replicate package functionality
- Ignore package best practices

## Performance Considerations

### Activity Logging

- **Batch Operations**: Use Spatie's batch UUID for performance
- **Selective Logging**: Configure which events to log
- **Cleanup**: Implement regular activity log cleanup

### Event Sourcing

- **Snapshot Strategy**: Use snapshots for performance
- **Projection Optimization**: Optimize event projections
- **Storage Strategy**: Consider event archiving

## Documentation References

### Package Documentation
- [Spatie Laravel ActivityLog](https://spatie.be/docs/laravel-activitylog/v4/introduction)
- [Spatie Laravel EventSourcing](https://spatie.be/docs/laravel-event-sourcing/v1/introduction)

### Laraxot Philosophy
- [Third-Party Model Inheritance](../xot/docs/third-party-model-inheritance-philosophy.md)
- [Event Sourcing Patterns](#event-sourcing-patterns-8c7b7fb055)

---

**Integration Status**: ✅ Fully compatible with Spatie package ecosystem
**Performance**: High - leverages optimized package implementations
**Scalability**: Excellent - designed for high-volume activity logging


<a id="02-architettura-5e9b8e1c6b"></a>

## Architettura Bank (Event Sourcing)

Fonte `use_cases/bank/02-architettura.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architettura Bank (Event Sourcing)"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "architettura bank (event sourcing) activity"
status: superseded
superseded_by: architettura.md
~~~

</details>

Testo uguale o quasi a [Topic architettura](#architettura-f4e7ac9171). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.


<a id="architecture-ec98f1268f"></a>

## Architettura di Larabank con Event Sourcing

Fonte `use_cases/bank/architecture.md` · stato draft

# Architettura di Larabank con Event Sourcing

## Introduzione

Larabank è un'applicazione di esempio creata da Spatie per illustrare l'uso dell'Event Sourcing in Laravel attraverso aggregate e proiettori. Questa documentazione analizza l'architettura di Larabank per adattarla come caso d'uso nel modulo `Activity`.

## Componenti Principali

### 1. Radice Aggregate: AccountAggregateRoot

La radice aggregate incapsula la logica di business per un conto bancario. Garantisce che le operazioni rispettino le regole definite, come il limite di saldo di -5000.

- **Responsabilità**:
  - Gestione delle transazioni (depositi e prelievi).
  - Verifica dei limiti di saldo.
  - Registrazione degli eventi rilevanti.
- **Eventi Gestiti**:
  - `AccountCreated`
  - `MoneyDeposited`
  - `MoneyWithdrawn`
  - `LimitHit`
  - `LoanProposalSent`

### 2. Eventi

Gli eventi rappresentano azioni significative nel sistema bancario. Ogni evento è immutabile e cattura un cambiamento di stato.

- **AccountCreated**: Registra la creazione di un nuovo conto con un saldo iniziale.
- **MoneyDeposited**: Registra un deposito sul conto.
- **MoneyWithdrawn**: Registra un prelievo dal conto.
- **LimitHit**: Registra quando il saldo raggiunge il limite di -5000.
- **LoanProposalSent**: Registra l'invio di una proposta di prestito dopo tre tentativi consecutivi di superare il limite.

### 3. Proiettori

I proiettori costruiscono viste di lettura ottimizzate per le query, basate sugli eventi registrati.

- **AccountBalanceProjector**: Aggiorna il saldo corrente di ogni conto.
- **LimitHitProjector**: Conta quante volte un conto ha raggiunto il limite, triggerando una proposta di prestito se necessario.
- **TransactionHistoryProjector**: Registra la cronologia delle transazioni per report dettagliati.

### 4. Modelli di Lettura

I modelli di lettura sono tabelle o collezioni costruite dai proiettori per query efficienti.

- **AccountBalance**: Contiene il saldo attuale di ogni conto.
- **LimitHitCount**: Tiene traccia del numero di volte che il limite è stato raggiunto.
- **TransactionHistory**: Memorizza lo storico di tutte le transazioni.

## Flusso dei Dati

1. **Comando**: Un comando (es. `DepositMoney`, `WithdrawMoney`) viene inviato alla radice aggregate.
2. **Validazione**: La radice aggregate valida il comando in base allo stato corrente (es. verifica se un prelievo porterebbe il saldo sotto il limite).
3. **Evento**: Se valido, un evento viene generato e registrato nel flusso di eventi.
4. **Applicazione**: L'evento viene applicato alla radice aggregate per aggiornare lo stato.
5. **Proiezione**: I proiettori ascoltano l'evento e aggiornano i modelli di lettura.
6. **Query**: Le interfacce utente o API interrogano i modelli di lettura per mostrare dati aggiornati.

## Schema Architetturale

```
[Comando] --> [Radice Aggregate] --> [Eventi] --> [Flusso Eventi]
                                                  |
                                           [Proiettori]
                                                  |
                                        [Modelli di Lettura] --> [UI/API]
```

## Considerazioni Tecniche

- **Persistenza Eventi**: Gli eventi sono salvati in un database con metadati (UUID, tipo evento, dati, timestamp).
- **Rigiocata Eventi**: Gli eventi possono essere rigiocati per ricostruire lo stato o creare nuovi modelli di lettura.
- **Snapshot**: Per conti con molte transazioni, salvare snapshot periodici dello stato della radice aggregate per ridurre il numero di eventi da rigiocare.
- **Scalabilità**: Utilizzare code (es. Laravel Queue) per processare eventi e proiezioni in background.

## Adattamento al Modulo Activity

L'architettura di Larabank può essere adattata per gestire attività finanziarie nel contesto sanitario, come la gestione di budget per campagne o pagamenti per servizi. La radice aggregate potrebbe rappresentare un'entità finanziaria (es. un budget di progetto), mentre i proiettori creano report per amministratori o stakeholder.

## Conclusione

L'architettura di Larabank separa chiaramente le responsabilità tra logica di business (radice aggregate), registrazione storica (eventi) e query ottimizzate (proiettori e modelli di lettura). Questo approccio garantisce tracciabilità e flessibilità, rendendo il sistema bancario scalabile e adattabile a contesti come il nostro modulo `Activity`.


<a id="architettura-a23c8d62f5"></a>

## Architettura Bank (Event Sourcing)

Fonte `use_cases/bank/architettura.md` · stato draft

Testo uguale o quasi a [Topic architettura](#architettura-f4e7ac9171). Originale: `git cat-file -p 758caba1ae3452f9ccd0b155740bf09fd546a7e8`.


<a id="domain-model-a8e064d37e"></a>

## Modello di Dominio - Use Case Bancario

Fonte `use_cases/bank/domain-model.md`

# Modello di Dominio - Use Case Bancario

## Aggregate
- **Account**: rappresenta un conto bancario
- **Transaction**: rappresenta un'operazione (deposito, prelievo, trasferimento)

## Eventi (Event Sourcing)
- `AccountOpened`
- `MoneyDeposited`
- `MoneyWithdrawn`
- `MoneyTransferred`
- `TransferFailed`

## Comandi
- `OpenAccount`
- `DepositMoney`
- `WithdrawMoney`
- `TransferMoney`

## Proiezioni
- **AccountBalance**: saldo attuale del conto
- **TransactionHistory**: storico delle operazioni
- **TransferStatus**: stato dei trasferimenti

## Esempio di evento (Eventsauce/Projectors)
```php
class MoneyDeposited implements ShouldBeStored
{
    public function __construct(
        public string $accountUuid,
        public float $amount
    ) {}
}
```

## Esempio di comando
```php
class DepositMoney
{
    public function __construct(
        public string $accountUuid,
        public float $amount
    ) {}
}
```


<a id="02-architettura-efc0740a58"></a>

## Architettura di un  nome progetto ion Market

Fonte `use_cases/prediction_market/02-architettura.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architettura di un <nome progetto>ion Market"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "architettura di un <nome progetto>ion market activity"
status: superseded
superseded_by: architettura.md
~~~

</details>

Testo uguale o quasi a [Architettura di un <nome progetto>ion Market](#architettura-fea48e8503). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.


<a id="11-architettura-moduli-vs-domain-0d34436f46"></a>

## Architettura a Moduli vs Domain per  nome progetto ion Market

Fonte `use_cases/prediction_market/11-architettura-moduli-vs-domain.md`

Testo uguale o quasi a [Architettura a Moduli vs Domain per  nome progetto ion Market](#architettura-moduli-vs-domain-f89dcf455d). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.


<a id="architecture-dcb2321b94"></a>

## 🏗️ Architettura del Modulo <nome progetto>ion Market

Fonte `use_cases/prediction_market/architecture.md` · stato draft

# 🏗️ Architettura del Modulo <nome progetto>ion Market

## 🌟 Panoramica dell'Architettura

L'architettura del modulo <nome progetto>ion Market è progettata seguendo i principi del **Domain-Driven Design (DDD)** e dell'**Event Sourcing**, garantendo scalabilità, manutenibilità e tracciabilità completa di tutte le operazioni.

## 🧱 Componenti Fondamentali

### 1. Dominio (Domain Layer)

#### Aggregate Roots

##### Market Aggregate
- **Responsabilità**:
  - Gestione del ciclo di vita del mercato (creazione, aggiornamento, chiusura)
  - Validazione delle operazioni in base allo stato corrente
  - Emissione di eventi di dominio
- **Regole di Business**:
  - Un mercato può accettare scommesse solo se nello stato `OPEN`
  - Le quote vengono ricalcolate ad ogni scommessa secondo la regola LMSR (Logarithmic Market Scoring Rule) per garantire prezzi dinamici e liquidità automatica
  - La risoluzione è consentita solo dopo la data di chiusura

##### UserBettingProfile Aggregate
- **Responsabilità**:
  - Gestione del saldo utente
  - Tracciamento delle scommesse attive
  - Validazione della capacità di scommessa

#### Value Objects
- `MarketId`: Identificatore univoco del mercato (UUID v4)
- `UserId`: Identificativo dell'utente
- `BetId`: Identificativo univoco della scommessa
- `Money`: Value object per gestire gli importi monetari
- `Odds`: Calcolo e gestione delle quote
- `TimeRange`: Periodo di validità del mercato

### 2. Applicazione (Application Layer)

#### Comandi (Commands)
- `CreateMarketCommand`: Crea un nuovo mercato
- `PlaceBetCommand`: Registra una nuova scommessa
- `CancelBetCommand`: Annulla una scommessa esistente
- `ResolveMarketCommand`: Risolve un mercato con l'esito
- `DistributePayoutsCommand`: Distribuisce i pagamenti

#### Query (Queries)
- `GetActiveMarketsQuery`: Elenca i mercati aperti
- `GetMarketDetailsQuery`: Dettagli di un mercato specifico
- `GetUserBetsQuery`: Storico scommesse utente
- `GetMarketOddsQuery`: Quote aggiornate di un mercato

### 3. Infrastruttura (Infrastructure Layer)

#### Repository
- `MarketRepository`: Gestisce il salvataggio/recupero degli aggregate
- `UserBettingProfileRepository`: Gestisce i profili di scommessa
- `EventStore`: Memorizza gli eventi in modo persistente

#### Proiezioni (Projections)
- `MarketStatusProjection`: Stato corrente dei mercati
- `UserBalanceProjection`: Saldo e storico transazioni
- `MarketOddsProjection`: Calcolo in tempo reale delle quote
- `BetHistoryProjection`: Storico delle scommesse con filtri

#### Process Manager
- `BettingProcessManager`: Gestisce i flussi di lavoro complessi
- `PayoutProcessManager`: Coordina la distribuzione dei pagamenti

## Lezioni Apprese dai Progetti Spatie

Analizzando i progetti `laravel-shop-main` e `laravel-shop-command-bus`, ho identificato diversi principi architetturali che possono essere applicati al nostro mercato delle previsioni:

- **Event Sourcing come Fondamento**: Entrambi i progetti utilizzano Event Sourcing per tracciare ogni modifica allo stato del sistema (es. aggiunta di un articolo al carrello). Nel contesto del mercato delle previsioni, possiamo usare eventi come `<nome progetto>ionMade`, `MarketResolved` o `BetPlaced` per costruire una storia immutabile delle interazioni degli utenti. Questo garantisce tracciabilità e auditabilità, cruciali per un sistema che gestisce scommesse o previsioni.
- **Aggregate Root per la Logica di Business**: Nei progetti Spatie, gli aggregate come `CartAggregateRoot` centralizzano la logica di business, decidendo quali eventi generare in risposta a comandi. Per il nostro sistema, possiamo creare un `MarketAggregate` che gestisce la creazione di mercati, l'accettazione di previsioni e la risoluzione dei risultati.
- **Proiettori per Viste Ottimizzate**: Spatie utilizza proiettori per trasformare eventi in viste ottimizzate per le query (es. una tabella che mostra il contenuto del carrello). Possiamo adottare lo stesso approccio per generare viste in tempo reale delle classifiche degli utenti, dei mercati attivi e dei risultati storici.

## Struttura Modulare e Domain-Driven Design

Basandoci sulla documentazione di Laravel Modules ([https://laravelmodules.com/docs/12/getting-started/introduction](https://laravelmodules.com/docs/12/getting-started/introduction)), possiamo strutturare il nostro mercato delle previsioni come un modulo isolato all'interno del progetto più ampio:

- **Isolamento del Modulo**: Creare un modulo `<nome progetto>ionMarket` in `Modules/<nome progetto>ionMarket` ci permette di sviluppare e testare il sistema in modo indipendente, con la possibilità di riutilizzarlo in altri progetti. Questo modulo avrà la propria struttura di directory con `app`, `config`, `database`, ecc.
- **Organizzazione DDD Interna**: All'interno del modulo, possiamo adottare una struttura ispirata al Domain-Driven Design, simile a quella di Spatie. Ad esempio, `Modules/<nome progetto>ionMarket/app/Domain/Market` conterrà aggregate, eventi e proiettori relativi ai mercati delle previsioni.

## Architettura Proposta

### Componenti Principali

- **Modulo <nome progetto>ionMarket**: Isolato e riutilizzabile, contiene tutta la logica del mercato delle previsioni.
- **Domain/Market**: Contiene `MarketAggregate` per la logica di business, eventi come `<nome progetto>ionMade` e proiettori per viste come `MarketSummary`.
- **Domain/User<nome progetto>ion**: Gestisce le previsioni degli utenti con eventi come `BetPlaced` e viste per le statistiche personali.
- **Controllers**: Punti di ingresso per comandi utente, come creare un mercato o fare una previsione.
- **Projections**: Tabelle ottimizzate per query, come classifiche e mercati attivi.

### Flusso di Dati

1. Un utente invia un comando tramite un controller (es. creare un mercato).
2. L'aggregate `MarketAggregate` valida il comando e genera eventi (es. `MarketCreated`).
3. Gli eventi sono salvati nel database per la tracciabilità (Event Sourcing).
4. I proiettori aggiornano viste ottimizzate per le query (es. una lista di mercati attivi).
5. Le viste sono utilizzate per mostrare dati agli utenti in modo efficiente.

### Vantaggi di Questo Approccio

- **Tracciabilità**: Grazie a Event Sourcing, ogni azione nel mercato delle previsioni è registrata come evento, garantendo un audit trail completo.
- **Scalabilità**: La struttura modulare consente di sviluppare e distribuire il sistema indipendentemente, mentre l'organizzazione DDD mantiene la logica di business chiara.
- **Manutenzione**: La separazione tra logica di scrittura (aggregate) e lettura (proiettori) facilita gli aggiornamenti e le ottimizzazioni.

## Flusso dei Dati

### 4. Interfaccia (Interface Layer)

#### API REST
- `MarketController`: Gestione mercati
- `BetController`: Gestione scommesse
- `ReportController`: Generazione report

#### Comandi Console
```bash

# Gestione Mercati
market:create
market:close
market:resolve

# Gestione Scommesse
bet:place
bet:cancel
bet:refund

# Report e Manutenzione
market:report
user:balance:recalculate
```

## 🔄 Flusso dei Dati

### 1. Flusso di Creazione Mercato
```mermaid
sequenceDiagram
    participant C as Client
    participant API as API Controller
    participant Cmd as Command Handler
    participant AR as Aggregate Root
    participant ES as Event Store

    C->>API: POST /api/markets
    API->>Cmd: CreateMarketCommand
    Cmd->>AR: handle()
    AR->>AR: validate()
    AR->>AR: apply(MarketCreated)
    AR->>ES: save([MarketCreated])
    ES-->>AR: Confirmed
    AR-->>Cmd: MarketCreatedEvent
    Cmd-->>API: 201 Created
    API-->>C: { marketId, status }
```

### 2. Flusso di Piazzamento Scommessa
```mermaid
sequenceDiagram
    participant C as Client
    participant API as API Controller
    participant Cmd as Command Handler
    participant AR as Market Aggregate
    participant UP as UserProfile Aggregate
    participant ES as Event Store

    C->>API: POST /api/bets
    API->>Cmd: PlaceBetCommand
    Cmd->>AR: handle()
    AR->>AR: validateMarket()
    AR->>UP: canPlaceBet()
    UP-->>AR: true/false
    AR->>AR: apply(BetPlaced)
    AR->>ES: save([BetPlaced])
    ES-->>AR: Confirmed
    AR-->>Cmd: BetPlacedEvent
    Cmd-->>API: 202 Accepted
    API-->>C: { betId, status }
```

## 🏗️ Modello dei Dati

### Modello Eventi
```typescript
interface MarketCreated {
  eventType: 'MarketCreated';
  marketId: string;
  title: string;
  description: string;
  outcomes: string[];
  opensAt: string;
  closesAt: string;
  createdBy: string;
  createdAt: string;
}

interface BetPlaced {
  eventType: 'BetPlaced';
  betId: string;
  marketId: string;
  userId: string;
  outcome: string;
  amount: number;
  odds: number;
  placedAt: string;
}
```

### Modello di Lettura
```sql
CREATE TABLE market_summaries (
  id UUID PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  status ENUM('PENDING', 'OPEN', 'CLOSED', 'RESOLVED') NOT NULL,
  total_bets INT DEFAULT 0,
  total_amount DECIMAL(15, 2) DEFAULT 0.00,
  winning_outcome VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL,
  updated_at TIMESTAMP NOT NULL,
  resolved_at TIMESTAMP NULL
);

CREATE TABLE user_bets (
  id UUID PRIMARY KEY,
  market_id UUID NOT NULL,
  user_id UUID NOT NULL,
  outcome VARCHAR(255) NOT NULL,
  amount DECIMAL(15, 2) NOT NULL,
  potential_payout DECIMAL(15, 2) NOT NULL,
  status ENUM('PENDING', 'WON', 'LOST', 'CANCELLED') NOT NULL,
  placed_at TIMESTAMP NOT NULL,
  resolved_at TIMESTAMP NULL,
  FOREIGN KEY (market_id) REFERENCES market_summaries(id)
);
```

## 🛡️ Considerazioni sulla Sicurezza

1. **Autenticazione e Autorizzazione**
   - Tutti gli endpoint richiedono autenticazione JWT
   - Controlli di autorizzazione basati sui ruoli (USER, MARKET_MAKER, ADMIN)
   - Validazione degli input per prevenire SQL injection e XSS

2. **Protezione Dati**
   - Crittografia dei dati sensibili a riposo
   - Mascheramento delle informazioni sensibili nei log
   - Audit trail completo di tutte le operazioni

3. **Conformità**
   - GDPR per la gestione dei dati personali
   - KYC/AML per i pagamenti
   - Conservazione dei registri secondo le normative

## ⚡ Ottimizzazioni delle Performance

1. **Caching**
   - Cache Redis per le query più frequenti
   - Cache a più livelli (application, database, CDN)
   - Invalidazione intelligente della cache basata sugli eventi

2. **Elaborazione Asincrona**
   - Code di lavoro per operazioni pesanti
   - Elaborazione in batch per i report
   - WebSockets per aggiornamenti in tempo reale

3. **Ottimizzazioni del Database**
   - Indicizzazione ottimizzata per le query più comuni
   - Partizionamento delle tabelle di grandi dimensioni
   - Archiviazione a caldo/freddo per i dati storici

## 📈 Metriche e Monitoraggio

1. **Metriche Chiave**
   - Numero di mercati attivi
   - Volume delle scommesse
   - Tempo di risposta medio delle API
   - Tasso di conversione (visite → scommesse)

2. **Allarmi**
   - Errori di validazione
   - Tempi di risposta elevati
   - Tassi di errore delle API
   - Anomalie nei volumi di scommesse

## 🔄 Deployment e Scalabilità

### Configurazione Consigliata
- **Web Server**: 2+ istanze con bilanciamento del carico
- **Database**: Replica master-slave con letture scalabili
- **Cache**: Cluster Redis con persistenza
- **Code**: RabbitMQ o AWS SQS
- **Storage**: S3 compatibile per i file

### Strategie di Scalabilità
- **Orizzontale**: Aggiunta di nuovi nodi al cluster
- **Verticale**: Upgrade delle risorse dei server esistenti
- **Sharding**: Partizionamento dei dati per mercato/utente

## 🧪 Testing

### Test Unitari
- Test delle regole di business negli aggregate
- Test dei value objects
- Test degli handler dei comandi

### Test di Integrazione
- Test end-to-end dei flussi principali
- Test di persistenza degli eventi
- Test delle proiezioni

### Test di Performance
- Test di carico con migliaia di richieste concorrenti
- Test di stress per identificare i colli di bottiglia
- Benchmark delle query più critiche

## 🔄 Manutenzione e Operazioni

### Backup
- Backup incrementali ogni ora
- Backup completi giornalieri
- Test di ripristino settimanali

### Manutenzione Programmata
- Pulizia dei dati obsoleti
- Ricalcolo periodico delle statistiche
- Ottimizzazione degli indici del database

## 🔮 Roadmap Futura

1. **Integrazione con Pagamenti**
   - Supporto per più gateway di pagamento
   - Criptovalute e stablecoin
   - Sistemi di referral e bonus

2. **Funzionalità Avanzate**
   - Mercati condizionali
   - Scommesse in-game
   - Social features e competizioni

3. **Miglioramenti Tecnici**
   - Migrazione a microservizi
   - Implementazione di CQRS avanzato
   - Ottimizzazioni blockchain per la trasparenza
3. **Evento**: Se valido, un evento viene generato e registrato nel flusso di eventi.
4. **Applicazione**: L'evento viene applicato alla radice aggregate per aggiornare lo stato.
5. **Proiezione**: I proiettori ascoltano l'evento e aggiornano i modelli di lettura.
6. **Query**: Le interfacce utente o API interrogano i modelli di lettura per mostrare dati aggiornati.

## Schema Architetturale

```
[Comando] --> [Radice Aggregate] --> [Eventi] --> [Flusso Eventi]
                                                  |
                                           [Proiettori]
                                                  |
                                        [Modelli di Lettura] --> [UI/API]
```

## Considerazioni Tecniche

- **Persistenza Eventi**: Gli eventi sono salvati in un database (es. tabella `events`) con metadati (UUID, tipo evento, dati, timestamp).
- **Rigiocata Eventi**: In caso di necessità, gli eventi possono essere rigiocati per ricostruire lo stato o creare nuovi modelli di lettura.
- **Snapshot**: Per mercati con molte scommesse, salvare snapshot periodici dello stato della radice aggregate per ridurre il numero di eventi da rigiocare.
- **Scalabilità**: Utilizzare code (es. Laravel Queue) per processare eventi e proiezioni in background.

## Conclusione

Questa architettura separa chiaramente le responsabilità tra logica di business (radice aggregate), registrazione storica (eventi) e query ottimizzate (proiettori e modelli di lettura). L'Event Sourcing garantisce tracciabilità e flessibilità, rendendo il sistema di <nome progetto>ion Market scalabile e manutenibile.


<a id="architettura-moduli-vs-domain-f89dcf455d"></a>

## Architettura a Moduli vs Domain per  nome progetto ion Market

Fonte `use_cases/prediction_market/architettura-moduli-vs-domain.md`

# Architettura a Moduli vs Domain per <nome progetto>ion Market

## Introduzione
Un <nome progetto>ion market può essere implementato sia seguendo una struttura a moduli (Laravel Modules) sia una struttura a bounded context (Domain). Qui spieghiamo differenze, vantaggi, svantaggi e best practice.

## Struttura a Moduli (Laravel Modules)
- Ogni modulo è un dominio funzionale isolato (es. <nome progetto>ionMarket, User, Payment).
- Ogni modulo ha la sua `app/`, `config/`, `database/`, `resources/`, `routes/`, `tests/`, `composer.json`, `module.json`.
- Ideale per progetti enterprise, multi-team, multi-prodotto.
- Esempio:
```
Modules/
  <nome progetto>ionMarket/
    app/Events/
    app/Actions/
    app/Projectors/
    app/Reactors/
    app/Models/
    app/Providers/
    app/Http/
    app/Enums/
    app/DTO/
    config/
    database/
    resources/
    routes/
    tests/
    composer.json
    module.json
```

## Struttura a Domain (Bounded Context)
- Tutto il dominio <nome progetto>ion market è in una cartella (es. `app/Domain/<nome progetto>ionMarket/`).
- Suddivisione interna: `Events/`, `Actions/`, `Projectors/`, ecc.
- Ideale per progetti monolitici o con pochi domini.
- Esempio:
```
app/Domain/<nome progetto>ionMarket/
  Events/
  Actions/
  Projectors/
  Reactors/
  Models/
  Providers/
  Http/
  Enums/
  DTO/
```

## Tabella Comparativa
| Aspetto                | Moduli (Laravel Modules)         | Domain (Bounded Context)         |
|------------------------|----------------------------------|----------------------------------|
| Isolamento fisico      | ✅                               | ❌                               |
| Versionamento          | ✅                               | ❌                               |
| Riusabilità            | Alta                             | Limitata                         |
| Testabilità            | Alta                             | Alta                             |
| Dipendenze             | Isolate per modulo               | Centralizzate                    |
| Deploy indipendente    | Sì                               | No                               |
| Multi-prodotto         | Sì                               | No                               |

## Pro e Contro
- **Moduli**: +Riusabilità, +Isolamento, +Deploy, -Boilerplate
- **Domain**: +Semplicità, +Chiarezza, -Riusabilità, -Isolamento

## Linee Guida
- Progetti enterprise: preferire moduli
- Progetti piccoli: domain
- Ogni modulo = bounded context
- All'interno del modulo, seguire pattern Domain (Events, Actions, ecc.)

## Collegamenti correlati
- [Documentazione Laravel Modules](https://laravelmodules.com/docs/12/getting-started/introduction)
- [Event Sourcing Spatie](https://spatie.be/docs/laravel-event-sourcing)
- [CQRS e DDD](https://martinfowler.com/bliki/CQRS.html)
- [Best practice modularità](https://laravelmodules.com/docs/12/basic-usage/creating-a-module)
- [Esempi di modularizzazione](https://github.com/nWidart/laravel-modules)
- [Indice prediction_market](raccolta-funzionalita-parte-a.md#readme-aefc7e9958)
- [Architettura prediction_market](./02_architettura.md)
- [Best practice prediction_market](./04_best_practice.md)
- [API prediction_market](./06_api.md)
- [Testing prediction_market](./07_test.md)
- [Indice <nome progetto>ion_market](./readme.md)
- [Architettura <nome progetto>ion_market](./02_architettura.md)
- [Best practice <nome progetto>ion_market](./04_best_practice.md)
- [API <nome progetto>ion_market](./06_api.md)
- [Testing <nome progetto>ion_market](./07_test.md)


<a id="architettura-fea48e8503"></a>

## Architettura di un <nome progetto>ion Market

Fonte `use_cases/prediction_market/architettura.md` · stato draft

#### Pattern Principali
- **Event Sourcing**: ogni cambiamento di stato è registrato come evento immutabile.
- **Proiezioni**: viste di lettura generate dagli eventi (es. saldo, classifica, storico scommesse).
- **Reattori**: gestiscono effetti collaterali (notifiche, pagamenti, aggiornamento quote).
- **Aggregate Root**: incapsula la logica di business e garantisce la coerenza dello stato.
- **CQRS**: separa le operazioni di scrittura (comandi) da quelle di lettura (query).
- **Bus dei Comandi**: instrada i comandi verso le aggregate root.
- **Oracoli**: servizi che forniscono dati reali (esito eventi) agli smart contract.
- **Microservizi**: ogni dominio (mercato, utente, pagamento) può essere un servizio separato.

#### Struttura Consigliata
- Moduli separati per Activity (mercati), User (utenti), Wallet (pagamenti), Oracle (esiti)
- Event sourcing tramite `spatie/laravel-event-sourcing`
- CQRS e bus dei comandi
- Integrazione con oracoli esterni per la chiusura dei mercati
- Proiezioni ottimizzate per query rapide
- Snapshotting per aggregati con molti eventi

#### Approccio Minimalista e Pragmatico (ispirato a cnastasi/event-sourcing-with-laravel)
- Per PoC/demo, una struttura semplice con pochi context e comandi console è efficace e facilmente testabile.
- **Context**: separare la logica in MarketContext, UserContext, WalletContext, OracleContext.
- **Console Commands**: entrypoint principale per interagire con il dominio (es. `market:create`, `market:bet`, `market:close`, `user:deposit`, `user:withdraw`).
- **Motivazione**: semplicità, automazione, testabilità.

#### Esempio di Context e Comando Console
```php
// app/Contexts/MarketContext/Console/CreateMarket.php
class CreateMarket extends Command {
    protected $signature = 'market:create {question}';
    public function handle() {
        // logica per creare un nuovo mercato
    }
}
```

#### Evoluzione verso Modularità
- Da una struttura minimalista si può evolvere verso moduli separati e architetture più complesse man mano che il progetto cresce.
- Ogni context può diventare un modulo indipendente.

#### Zen
- "Sii pragmatico: la semplicità vince nelle demo e nei PoC."
- "Ogni cambiamento è una storia, ogni comando è un'intenzione esplicita."


<a id="domain-model-9fd7dd36fb"></a>

## Modello di Dominio -  nome progetto ion Market

Fonte `use_cases/prediction_market/domain-model.md`

# Modello di Dominio - <nome progetto>ion Market

## Aggregate
- **Market**: rappresenta un mercato predittivo
- **Bet**: rappresenta una scommessa
- **Outcome**: rappresenta un possibile esito

## Eventi
- `MarketCreated`
- `BetPlaced`
- `MarketClosed`
- `PayoutProcessed`

## Comandi
- `CreateMarket`
- `PlaceBet`
- `CloseMarket`
- `ProcessPayout`

## Proiezioni
- **MarketStatus**: stato attuale dei mercati
- **UserBalance**: saldo utente aggiornato in tempo reale
- **BetHistory**: storico delle scommesse

## Esempio di evento
```php
class BetPlaced implements ShouldBeStored
{
    public function __construct(
        public string $marketUuid,
        public string $userUuid,
        public float $amount,
        public string $outcome
    ) {}
}
```


<a id="02-architettura-c0afb29cdf"></a>

## Architettura di uno Shop Event Sourced

Fonte `use_cases/shop/02-architettura.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architettura di uno Shop Event Sourced"
type: note
updated: 2026-10-07
tags: [docs, activity, use_cases]
qmd: "architettura di uno shop event sourced activity"
status: superseded
superseded_by: architettura.md
~~~

</details>

Testo uguale o quasi a [Architettura di uno Shop Event Sourced](#architettura-bb108d24f0). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.


<a id="architecture-54a287dd1b"></a>

## Architettura del Carrello della Spesa

Fonte `use_cases/shop/architecture.md`

# Architettura del Carrello della Spesa

## Introduzione

L'architettura di un carrello della spesa basato su Event Sourcing si concentra sulla gestione dello stato attraverso una sequenza di eventi. Questo approccio consente di tracciare ogni modifica, garantendo un audit trail completo e una separazione chiara della logica di business.

## Struttura di Laravel Shop Main

Il progetto `laravel-shop-main` è un'applicazione completa che dimostra l'uso dell'Event Sourcing per un carrello della spesa. La struttura rilevante è:

- **Domain**: Contiene la logica di business suddivisa in aggregate, eventi e azioni.
  - **Cart**: Gestisce il carrello con eventi come `CartItemAdded`, `CartCheckedOut`.
  - **Order**: Traccia gli ordini con eventi come `OrderPlaced`, `OrderPaid`.
- **Http/Controllers**: Punto di ingresso per interagire con il carrello tramite azioni come aggiungere articoli o completare il checkout.

Il flusso degli eventi è descritto in un diagramma temporale (`/docs/timeline.png`), che mostra come gli eventi modificano lo stato del carrello.

## Struttura di Laravel Shop Command Bus

Il progetto `laravel-shop-command-bus` è un pacchetto più strutturato, con un focus su un command bus per gestire i comandi e gli eventi. La struttura include:

- **Cart**: Gestione del carrello con eventi e aggregate.
- **Customer**, **Inventory**, **Order**, **Payment**, **Product**: Moduli separati per diverse entità del negozio.
- **ShopServiceProvider**: Configura il pacchetto per l'integrazione con Laravel.

## Principi di Event Sourcing

- **Eventi come Fonte di Verità**: Ogni azione (aggiungere un articolo, checkout) genera un evento che viene salvato. Lo stato del carrello è ricostruito rigiocando questi eventi.
- **Aggregate**: Incapsulano la logica di business, decidendo quali eventi generare in risposta a un comando.
- **Separazione delle Responsabilità**: I comandi modificano lo stato, mentre le query leggono lo stato ricostruito.

## Flusso Tipico

1. Un utente aggiunge un articolo al carrello (comando).
2. L'aggregate del carrello genera un evento `CartItemAdded`.
3. L'evento viene salvato e lo stato del carrello aggiornato.
4. Eventuali proiettori o listener reagiscono all'evento per aggiornare viste o triggerare altre azioni.


<a id="architettura-bb108d24f0"></a>

## Architettura di uno Shop Event Sourced

Fonte `use_cases/shop/architettura.md` · stato draft

#### 1. Modularità e Bounded Context
- Ogni dominio (Order, Cart, Product, Payment, Inventory, Customer) è una cartella autonoma.
- Ogni dominio contiene: AggregateRoot, Events, Projectors, Projections, Actions, DTO, State, Exceptions.

#### 2. Event Sourcing
- Ogni cambiamento di stato è un evento immutabile (es. `OrderCreated`, `ProductAddedToCart`).
- Gli eventi sono l'unica fonte di verità: lo stato si ricostruisce dal log eventi.
- **Esempio**:
```php
class OrderCreated extends ShouldBeStored {
    public function __construct(public string $orderUuid, public OrderData $orderData, public Carbon $createdAt) {}
}
```

#### 3. CQRS (Command Query Responsibility Segregation)
- **Comandi**: mutano lo stato (es. `CreateOrder`, `AddProductToCart`).
- **Query**: leggono lo stato (es. `GetOrderDetails`).
- **Pro**: performance, chiarezza, scalabilità.
- **Contro**: maggiore complessità iniziale.

#### 4. Aggregate Root
- Incapsula la logica di business e decide se un evento può essere registrato.
- Garantisce la coerenza delle regole di dominio.
- **Esempio**:
```php
class OrderAggregateRoot extends AggregateRoot {
    public function create(Cart $cart) { ... }
    public function complete(string $invoicePath) { ... }
}
```

#### 5. Projectors e Projections
- I projectors ascoltano gli eventi e aggiornano le tabelle di lettura (proiezioni).
- Le proiezioni sono ottimizzate per la lettura (es. dashboard, report, API).
- **Esempio**:
```php
class OrderProjector extends Projector {
    public function onOrderCreated(OrderCreated $event) { ... }
}
```

#### 6. Reactors
- Gestiscono effetti collaterali (es. invio email, notifiche, integrazioni esterne).
- Separano la logica di dominio dagli effetti esterni.
- **Esempio**:
```php
class SecondCompletedOrderReactor implements Reactor {
    public function onOrderCompleted(OrderCompleted $event) {
        // invia email di congratulazioni se è il secondo ordine completato
    }
}
```

#### 7. DTO (Data Transfer Object)
- Oggetti immutabili per passare dati tra livelli.
- Favoriscono chiarezza e type safety.

#### 8. State Machine
- Gestione esplicita degli stati (Pending, Completed, Cancelled, ecc.).
- Più leggibile e testabile di semplici flag.

#### 9. Eccezioni di Dominio
- Ogni violazione di regola di business lancia un'eccezione specifica.
- Migliora la robustezza e la chiarezza del dominio.

#### 10. Console Commands come entrypoint
- I comandi console sono spesso il modo più semplice e pragmatico per interagire con il dominio in demo, PoC o sistemi semplici.
- Esempi: `product:list`, `product:purchase`, `product:register`, `product:replenish`.
- **Motivazione**: semplicità, testabilità, automazione.

#### 11. Pattern Phoenix Context
- Separare la logica di dominio in "contesti" (es. ProductContext, OrderContext) per isolare responsabilità e facilitare la manutenzione.
- Ogni context gestisce la propria logica, eventi, proiezioni e reactors.

#### 12. Testabilità
- Ogni aggregate, evento, proiezione è testabile in isolamento.
- Test di flusso end-to-end tramite replay degli eventi.

#### 13. Alternative e Scelte
- **CRUD tradizionale**: più semplice, ma senza audit e rollback.
- **Event Sourcing**: più complesso, ma auditabile e estendibile.
- **CQRS**: separa responsabilità, ma richiede più codice.
- **Approccio minimalista**: per demo o PoC, una struttura semplice con pochi comandi console e proiezioni può essere sufficiente.

#### 14. Zen e Religione
- Ogni modulo fa una cosa sola e bene.
- La logica di business non conosce la persistenza.
- Ogni cambiamento è un evento, ogni evento è una storia.
- "Sii pragmatico: la semplicità vince sempre nelle demo e nei PoC".


<a id="actions-convention-0cfc474190"></a>

## Actions convention

Fonte `wiki/concepts/actions-convention.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Actions convention
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "actions convention activity"
status: superseded
superseded_by: ../../actions-convention.md
~~~

</details>

Testo uguale o quasi a [Actions Convention](../argomenti/documentazione-e-agenti.md#actions-convention-ee49b383bc). Originale: `git cat-file -p 8c77854edeee723c8a6396939ec979a9c90bde35`.


<a id="activity-log-single-migration-contract-ceb0a9a447"></a>

## activity_log — una migrazione per modello

Fonte `wiki/concepts/activity-log-single-migration-contract.md`

Testo uguale o quasi a [Topic activity-log](raccolta-conoscenza-parte-a.md#activity-log-42e41d5187). Originale: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/reference/raccolta-architettura.md`.

Righe presenti solo qui:


**Bump timestamp**

```text
cd laravel/Modules/Activity/database/migrations
mv 2026_06_10_141000_create_activity_table.php \
   2026_06_10_142000_create_activity_table.php
```
Mai `--force`. Mai `RefreshDatabase`.

**Storico**

File errati in `database/migrations/_bak/README.md`.

**Runtime**

`ActivityLogSchema::isWritable()` — verifica `attribute_changes` prima di loggare (FO/registrazione).

**Collegamenti**

- activity-log-attribute-changes-column
- [notifications-database-contract](../../../Notify/docs/wiki/concepts/notifications-database-contract.md)
- [one-migration-per-model](../../../../../docs/wiki/memories/one-migration-per-model-bump-timestamp.md)


<a id="activity-migration-ownership-94aad52f3b"></a>

## Activity Migration Ownership

Fonte `wiki/concepts/activity-migration-ownership.md`

# Activity Migration Ownership

- **Owner module**: `Modules\Activity`. The `activity_log` table is the sole persistence for the `Activity` model, therefore the migration lives in the Activity module.
- **Canonical migration**: `Modules/Activity/database/migrations/2024_01_01_000002_create_activity_table.php` (creates the table) **plus** any schema evolution should be performed inside the same file via `tableUpdate` – **do not** create additional `*_add_*` or `*_fix_*` migration files for the same table.
- **Why**: Enforcing the **one‑migration‑per‑model** principle (see `docs/wiki/bmad/architecture-one-migration-per-model.md`) guarantees a single source‑of‑truth for the table schema, avoids drift, and respects the **module‑model parity** rule (N models = N migrations).
- **Procedure**:
  1. Verify that *only one* migration matches `create_activity_log_table` in `Modules/Activity/database/migrations/`.
  2. If a schema change is required (e.g., adding `attribute_changes` column, fixing `causer_id` to UUID), edit the existing migration:
     - Add the column logic inside the existing `tableUpdate` closure.
     - **Bump the timestamp** of the migration filename (e.g., `2026_07_01_000000_update_activity_log_schema.php`). The timestamp is the heartbeat of the change.
  3. Run `php artisan migrate` (forward‑only, no `--force`, no `--path`).
  4. Keep the migration **idempotent**: guard each column addition with `if (! $this->hasColumn(...))`.
- **Result**: A single, versioned migration governs the `activity_log` table, adhering to the DRY/KISS/Zen philosophy and keeping the migration graph clean.

> **Zen** – One table, one owner, one migration. The timestamp is the pulse of evolution.


<a id="anti-pattern-model-env-hack-5d1b074285"></a>

## Anti-Pattern: Environment-Specific Logic in Models

Fonte `wiki/concepts/anti-pattern-model-env-hack.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Anti pattern model env hack
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "anti-pattern: environment-specific logic in models activity"
status: superseded
superseded_by: ../../anti-pattern-model-env-hack.md
~~~

</details>

Testo uguale o quasi a [Anti-Pattern: Environment-Specific Logic in Models](#anti-pattern-model-env-hack-606176d3b6). Originale: `git cat-file -p 8435ad2e664c4ac12852ae2eca3abb44b455efd4`.


<a id="anti-pattern-redundant-property-override-1b838f6d8d"></a>

## Anti pattern redundant property override

Fonte `wiki/concepts/anti-pattern-redundant-property-override.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Anti pattern redundant property override
module: Activity
type: note
updated: 2026-10-08
tags: [docs, activity, wiki]
qmd: "anti-pattern: redundant property override in extended models activity"
status: superseded
superseded_by: ../../anti-pattern-redundant-property-override.md
~~~

</details>

Testo uguale o quasi a [Anti-Pattern: Redundant Property Override in Extended Models](#anti-pattern-redundant-property-override-3c168bc221). Originale: `git cat-file -p 9f5207eb65d4ca2ec083d4747689c996ad9e127d`.


<a id="event-sourcing-patterns-8c7b7fb055"></a>

## Event sourcing patterns

Fonte `wiki/concepts/event-sourcing-patterns.md`

<a id="event-sourcing-patterns-8c7b7fb055-introduction"></a>
<a id="event-sourcing-patterns-8c7b7fb055-core-concepts"></a>
<a id="event-sourcing-patterns-8c7b7fb055-implementation-in-healthcare"></a>
<a id="event-sourcing-patterns-8c7b7fb055-practical-examples"></a>
<a id="event-sourcing-patterns-8c7b7fb055-performance-considerations"></a>
<a id="event-sourcing-patterns-8c7b7fb055-best-practices"></a>
<a id="event-sourcing-patterns-8c7b7fb055-real-world-use-cases"></a>

Testo uguale o quasi a [Advanced Event Sourcing Patterns for Healthcare Applications](../argomenti/event-sourcing.md#advanced-event-sourcing-patterns-1-d62bd87ab1), [Topic event-sourcing](raccolta-conoscenza-parte-a.md#event-sourcing-2b586fa871). Originale: `git cat-file -p be5b41b8b91cc9447b57536510d058742ee87503`.

Righe presenti solo qui:


**Conclusion**

Event Sourcing provides a robust foundation for healthcare applications by ensuring data integrity, auditability, and flexibility. By implementing these advanced patterns, `saluteora` can build a system that not only meets current requirements but can also evolve with future needs.


<a id="model-migration-seeder-rule-d3e2ee0c7c"></a>

## Regola: 1 Modello = 1 Migration + 1 Seeder — Modulo Activity

Fonte `wiki/concepts/model-migration-seeder-rule.md` · stato draft

# Regola: 1 Modello = 1 Migration + 1 Seeder: Modulo Activity

## Stato Attuale (2026-06-30)

| Elemento | Count | Note |
|----------|-------|------|
| Modelli Concrete | 3 (Activity, Snapshot, StoredEvent) | BaseModel è astratto |
| Migrations | 15 | Include 3 duplicate + _bak |
| Seeders | 3 | Corretto |

## Aree da Risolvere

### 1. Migrations Duplicate
```
2023_03_31_103350_create_activity_table.php
2023_03_31_103351_create_activity_table.php
2024_01_01_000001_create_activity_table.php
2024_01_01_000002_create_activity_table.php
2026_06_10_141000_create_activity_table.php
```

**Azione**: Mantieni solo `2026_06_10_141000_create_activity_table.php` (la più recente)

### 2. Seeders Mancanti
- ActivitySeeder ✓
- SnapshotSeeder ✓
- StoredEventSeeder ✓

## Piano di Risoluzione

1. [x] Rinomina migration duplicate in migration_bak (conferma utente)
2. [ ] Verifica PHPStan dopo pulizia
3. [ ] Aggiorna MigrationSeederRule nel modulo

## Dettaglio Modelli

| Modello | Table | Migration | Seeder | Status |
|--------|-------|-----------|--------|--------|
| Activity | activities | ✓ | ✓ | ✅ Completo |
| Snapshot | snapshots | ✓ | ✓ | ✅ Completo |
| StoredEvent | stored_events | ✓ | ✓ | ✅ Completo |
| BaseModel | N/A | ❌ | ❌ | ✅ Base astratto |

## Policy
| Modello | Policy |
|--------|--------|
| Activity | ActivityPolicy |
| Snapshot | SnapshotPolicy |
| StoredEvent | StoredEventPolicy |

## Note Architetturali
- Le policies seguono il modello 1:1 con i modelli
- BaseModel è astratto (no table)


<a id="no-app-support-queueable-actions-1051fd06fd"></a>

## Activity — `app/Support/` eliminato

Fonte `wiki/concepts/no-app-support-queueable-actions.md` · stato draft

# Activity — `app/Support/` eliminato

| Legacy | Destinazione |
|--------|--------------|
| `RedactModelAttributes` | `RedactModelAttributesAction` |
| `ActivityLogSchema` | `Actions/Schema/IsActivityLogSchemaWritableAction` |
| `ActivityLogger` (coordinator) | `Adapters/ActivityLogger` — delega alle Action |

Wave 2026-10-22: rimosso `app/Support/ActivityLogSchema.php`; test solo sotto `tests/Unit/Actions/`.

Zen: coordinator multi-metodo → `Adapters/`; use-case → `execute()`.


<a id="no-services-no-support-queueable-actions-5a3c50107f"></a>

## No Services / No Support — QueueableAction only

Fonte `wiki/concepts/no-services-no-support-queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "No Services / No Support — QueueableAction only"
type: concept
module: Activity
tags: [activity, services, support, actions, queueable-action, migration]
created: 2026-07-13
updated: 2026-07-13
qmd: "Activity module Services and Support banned use app Actions QueueableAction policy"
related:
  - no-app-support-queueable-actions.md
  - ../../../Xot/docs/wiki/concepts/queueable-action-trait-mandatory.md
  - ../../../Xot/docs/wiki/concepts/no-app-support-queueable-actions.md
status: active
~~~

</details>

# Activity — Services/Support vietati: solo Actions

## Regola

- **Mai** creare file in `app/Services/` o `app/Support/`
- **Sempre** `app/Actions/{Contexto}/FooAction.php`
- **Trait**: `use Spatie\QueueableAction\QueueableAction;`
- **Entrypoint**: unico metodo `execute(...)`
- **Chiamata**: `app(FooAction::class)->execute(...)`
- **Gruppi**: sottocartelle per attore/contesto (`Actions/Log/`, `Actions/Redact/`)

## Conversione

Vedi [no-app-support-queueable-actions.md](raccolta-architettura.md#no-app-support-queueable-actions-1051fd06fd) per il mapping legacy → Action.


<a id="queueable-action-execute-entrypoint-fdf71edc8e"></a>

## QueueableAction — unico ingresso `execute`

Fonte `wiki/concepts/queueable-action-execute-entrypoint.md` · stato draft

#### Religione (perché)

[spatie/laravel-queueable-action](https://github.com/spatie/laravel-queueable-action) incapsula **un’unità di business** in una classe con trait `QueueableAction`. Il contratto Laraxot fissa **un solo punto di ingresso pubblico**: `execute()`.

| Zen | Significato |
|-----|-------------|
| **Un verbo** | Ogni Action = un’intenzione; `execute` = «fallo ora» (sync o queued via `->onQueue()`) |
| **No Services** | Vietato `*Service`; la logica vive in `app/Actions/*Action.php` |
| **No metodi domain su Action aliasing** | Vietato `recordSubject()`, `cleanOld()`, `handle()` come API pubblica alternativa |
| **Trait obbligatorio** | Ogni file in `app/Actions/` usa `use QueueableAction` — audit: `bash bashscripts/tools/audit-queueable-action-trait.sh` |
| **Facade sì, duplicazione no** | Coordinatori in `app/Adapters/` — **senza** trait; delegano a `*Action->execute()` (`app/Support/` eliminato 2026-07-12) |

##### Filosofia

- **DRY:** un percorso di scrittura/lettura per ogni use case → meno divergenze (es. `ActivityLogger::recordSubject` vs `Activity::create` duplicati).
- **KISS:** `app(FooAction::class)->execute($args)` è grep-able e uniforme in tutto il monorepo.
- **Coda:** Spatie serializza la stessa `execute()`; metodi custom non entrano nel pipeline queueable.

#### Politica nel modulo Activity

##### Scrittura audit cross-modulo

`ActivityRecorderInterface` (altri moduli) → implementazione sottile:

```php
app(RecordSubjectActivityAction::class)->execute($modelClass, $modelId, $action, $changes);
```

**Vietato:** `app(ActivityLogger::class)->recordSubject(...)` — `ActivityLogger` non è l’Action; è un coordinator legacy.

##### Mappa Actions (canon)

| Action | `execute()` |
|--------|-------------|
| `RecordSubjectActivityAction` | subject class/id + event + properties |
| `LogActivityAction` | log generico con Model opzionali |
| `LogModelCreatedAction` / `Updated` / `Deleted` | lifecycle modello |
| `RestoreActivityAction` | ripristino da properties filtrate |
| `ActivityMaintenanceAction` | purge chunked per età |
| `Query/GetSubjectActivityLogAction` | lettura log per subject |
| `Query/GetUserActivitiesAction` | … altre query in `Actions/Query/` |

##### Coordinator `ActivityLogger`

Metodi pubblici (`log`, `created`, `getRecent`, `cleanOld`) **non** reimplementano SQL: chiamano `app(*Action::class)->execute(...)` o `new *Action(...)->execute()`.

#### Esempi

```php
// ✅ Cross-modulo — contract ActivityRecorder
app(RecordSubjectActivityAction::class)->execute(Ticket::class, $id, 'update', $changes);

// ✅ Query
app(GetSubjectActivityLogAction::class)->execute(Ticket::class, $id);

// ✅ Async (stesso ingresso)
app(RecordSubjectActivityAction::class)->onQueue('default')->execute(...);

// ❌ Metodo domain su classe non-Action
app(ActivityLogger::class)->recordSubject(...);

// ❌ handle() al posto di execute() (non è la convenzione Laraxot)
```

#### Riferimenti progetto

- [QUEUEABLE-ACTION-RULE](../../../../docs/QUEUEABLE-ACTION-RULE.md) — regola moduli
- [Xot queueable-actions](#queueable-actions-c2ff2aa791) — pattern DI + queue
- [no-services-rule](../../../../../../docs/wiki/rules/no-services-rule.md) — vietati Services

#### Backlink

- [wiki index Activity](../index.md)
- [architecture.md](#architecture-4e03c430fc) — overview (in aggiornamento verso Actions-only)


<a id="queueable-action-trait-mandatory-bd87d37d25"></a>

## QueueableAction trait — Activity

Fonte `wiki/concepts/queueable-action-trait-mandatory.md` · stato draft

#### Audit modulo

```bash
bash bashscripts/tools/audit-queueable-action-trait.sh
```

Stato 2026-07-12: **OK** — ogni file in `app/Actions/` ha il trait.

#### Fuori da `app/Actions/` (corretto)

| Classe | Path | Motivo |
|--------|------|--------|
| `ActivityLogger` | `app/Adapters/` | Facade multi-metodo (ex-`Support/`, eliminato 2026-07-12) |
| `ActivityRecorder` | `app/Adapters/` | Implementazione interface cross-modulo |

#### Canon

- [execute entrypoint](#queueable-action-execute-entrypoint-fdf71edc8e)
- [Regola progetto](../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md)

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# QueueableAction trait: Activity
~~~~~~

</details>


<a id="schemas-tables-pattern-dd855b94fe"></a>

## Schemas & Tables Pattern

Fonte `wiki/concepts/schemas-tables-pattern.md` · stato draft

# Schemas & Tables Pattern

## 1. Overview
The **Schemas & Tables Pattern** is an architectural decision to extract the configuration of Filament forms, tables, and infolists from the main `Resource` class into specialized, reusable classes. This improves maintainability, reduces class size, and facilitates testing.

## 2. Structure
For a given resource (e.g., `ActivityResource`), the structure is:
- `ActivityResource.php` (Orchestrator)
- `ActivityResource/`
    - `Schemas/`
        - `ActivityForm.php`
        - `ActivityInfolist.php`
    - `Tables/`
        - `ActivitiesTable.php`

## 3. Implementation Rules
- **Naming**: Classes in `Schemas/` are singular (`ModelNameForm`), while classes in `Tables/` are pluralized (`ModelNamesTable`) to match `XotBaseResource` auto-resolution.
- **Base Classes**:
    - Forms extend `Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm`.
    - Tables extend `Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable`.
    - Infolists extend `Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist`.
- **Translations**: Do NOT use `->label()` calls. The `LangServiceProvider` auto-resolves labels based on the namespace and key.

## 4. Resource Integration
`XotBaseResource` automatically attempts to resolve these classes in its `form()`, `table()`, and `infolist()` methods. If found, it calls the `configure()` method on them.

```php
// Example in ActivityResource.php
public function getFormSchema(): array
{
    return []; // Logic moved to ActivityForm.php
}
```

## 5. Benefits
- **Separation of Concerns**: UI logic is decoupled from resource orchestration.
- **DRY**: Schemas can be reused across different resources or widgets.
- **Clean Code**: Individual files are smaller and easier to audit with PHPStan.


<a id="xotbase-resource-zen-pattern-a36b3b0bb7"></a>

## XotBaseResource Zen Pattern

Fonte `wiki/concepts/xotbase-resource-zen-pattern.md`

# XotBaseResource Zen Pattern

## Zen Philosophy (2026-05-06)

**Core Rule**: `XotBaseResource` base class owns the `form()` and `table()` methods. Subclasses MUST NOT override them.

La frontiera vale per tutto il codice del modulo, inclusi test e fixture: una classe di supporto non puo estendere `Filament\*` direttamente. Deve usare la base dello stesso percorso in `Modules\Xot\Filament\*`, cosi i test esercitano lo stesso contratto architetturale della produzione.
The base class performs auto-discovery:
- `form()` → looks for `Schemas/<Model>Form::configure($schema)`
- `table()` → looks for `Tables/<Model>Table::configure($table)`

## Anti-Pattern (NEVER DO THIS)

```php
// WRONG: Overriding form()/table() - breaks Zen pattern
class ActivityResource extends XotBaseResource
{
    public static function form(Schema $schema): Schema
    {
        return ActivityForm::configure($schema); // WRONG: base class does this
    }

    public static function table(Table $table): Table
    {
        return ActivitiesTable::configure($table); // WRONG: base class does this
    }
}
```

**Remember**: "Se lo lasciavi stare tutto funzionava perché la magia la faceva XotBaseResource"

## Correct Pattern

```php
// CORRECT: Only override getPages(), nothing else for form/table
class ActivityResource extends XotBaseResource
{
    protected static ?string $model = Activity::class;

    public static function getPages(): array
    {
        return [
            'index' => ListActivities::route('/'),
            'create' => CreateActivity::route('/create'),
            'edit' => EditActivity::route('/{record}/edit'),
        ];
    }
}
```

## Base Class Magic

```
XotBaseResource::form()
    → auto-discovers Schemas/ActivityForm::configure($schema)
    → calls ActivityForm::getFormSchema() (static method)

XotBaseResource::table()
    → auto-discovers Tables/ActivitiesTable::configure($table)
    → calls ActivitiesTable::getTableColumns() (static method)
```

## Checklist for New Resources

- [ ] Extends `XotBaseResource`
- [ ] Only overrides `getPages()` (and `getRelations()` if needed)
- [ ] NO `form()` override
- [ ] NO `table()` override
- [ ] `Schemas/<Model>Form.php` exists with `static getFormSchema(): array`
- [ ] `Tables/<Model>Table.php` exists with `static getTableColumns(): array`
- [ ] No `->label()` calls (LangServiceProvider owns labels)
- [ ] Test e fixture non estendono classi `Filament\*` direttamente
- [ ] Safe functions preserved (`use function Safe\...`)

- [ ] Test e fixture non estendono classi `Filament\*` direttamente- [ ] Safe functions preserved (`use function Safe\...`)

## References

- Base class: `Modules/Xot/app/Filament/Resources/XotBaseResource.php`
- Example: `Modules/Activity/app/Filament/Resources/ActivityResource.php`
- Related: [[concepts/xotbase-resourceform-zen-pattern]]
- Related: [[concepts/xotbase-resource-table-zen-pattern]]


<a id="anti-patterns-0d213c4d81"></a>

## Anti patterns

Fonte `wiki/patterns/anti-patterns.md`

# Anti-patterns in Activity Module

## Model Environment Variable Hack
See: anti-pattern-model-env-hack.md content

## Redundant Property Override
See: anti-pattern-redundant-property-override.md content


<a id="queueable-action-execute-entrypoint-f4f685020c"></a>

## QueueableAction execute entrypoint

Fonte `wiki/rules/queueable-action-execute-entrypoint.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "QueueableAction execute entrypoint"
type: rule
module: Activity
confidence: high
created: 2026-07-12
updated: 2026-07-12
tags: [activity, actions, queueable-action, execute]
related:
  - ../../../../../docs/wiki/rules/queueable-action-execute-entrypoint.md
status: stub
qmd: "queueableaction execute entrypoint activity"
~~~

</details>

# QueueableAction execute entrypoint

Every PHP class under `Modules/Activity/app/Actions/` uses `Spatie\QueueableAction\QueueableAction` and exposes an `execute(...)` method.

Example: `RecordSubjectActivityAction::execute(...)` is the canonical subject-recording entrypoint.

Compatibility methods such as `ActivityLogger::log()` or `ActivityRecorder::record()` may remain only as wrappers; new code calls `execute(...)` on the target action.


<a id="anti-pattern-ede649bdb5"></a>

## Topic anti-pattern

Fonte `wiki/topics/anti-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic anti-pattern"
type: digest
status: active
qmd: "digest ceiling 100 anti-pattern"
~~~

</details>

# Topic anti-pattern

Sintesi automatica di 3 documenti (chiave `anti-pattern`).

## Anti-Pattern: Environment-Specific Logic in Models

_Fonte: `anti-pattern-model-env-hack.md`_

# Anti-Pattern: Environment-Specific Logic in Models

## Il Problema

```php
// ❌ ERRATO - MAI FARE QUESTO
class Activity extends Model
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        // HACK: Anti-pattern!
        if (app()->environment('testing')) {
            $this->connection = config('database.default');
        }
    }
}
```

## Perché è una Cagata

1. **Violazione Single Responsibility Principle**
   - Il modello gestisce dati, non configurazione ambientale
   - Mescola logica di business con logica di deployment

2. **Mascheramento del Problema Reale**
   - Il problema è la configurazione DB di test, non il modello
   - Invece di fixare `.env.testing` o `TestCase`, si bypassa

## Anti-Pattern: Environment-Specific Logic in Models

_Fonte: `wiki/concepts/anti-pattern-model-env-hack.md`_

# Anti-Pattern: Environment-Specific Logic in Models

## Il Problema

```php
// ❌ ERRATO - MAI FARE QUESTO
class Activity extends Model
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        // HACK: Anti-pattern!
        if (app()->environment('testing')) {
            $this->connection = config('database.default');
        }
    }
}
```

## Perché è una Cagata

1. **Violazione Single Responsibility Principle**
   - Il modello gestisce dati, non configurazione ambientale
   - Mescola logica di business con logica di deployment

2. **Mascheramento del Problema Reale**
   - Il problema è la configurazione DB di test, non il modello
   - Invece di fixare `.env.testing` o `TestCase`, si bypassa

## Anti-Pattern: Redundant Property Override in Extended Models

_Fonte: `wiki/concepts/anti-pattern-redundant-property-override.md`_

# Anti-Pattern: Redundant Property Override in Extended Models

## Il Problema

```php
// ❌ ERRATO - MAI FARE QUESTO
namespace Modules\Activity\Models;

use Spatie\Activitylog\Models\Activity as SpatieActivity;

class Activity extends SpatieActivity
{
    // VIOLAZIONE: Il parent già definisce questa proprietà!
    protected $table = 'activity_log';  // CAGATA!

    protected $fillable = [
        // ...
    ];
}
```

## Perché è una Cagata

1. **Violazione DRY** - La proprietà è già definita nel parent `Spatie\Activitylog\Models\Activity`
2. **Debito Tecnico** - Se Spatie cambia il nome tabella, il nostro override rompe l'aggiornamento
3. **Confusione** - Chi legge il codice pensa ci sia una ragione specifica per l'override
4. **Manutenzione** - Doppio punto di verità, aggiornamenti più complessi

## Regola d'Oro


<a id="architecture-a14a7698b5"></a>

## Topic architecture

Fonte `wiki/topics/architecture.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic architecture"
type: digest
status: active
qmd: "digest ceiling 100 architecture"
~~~

</details>

Sintesi automatica di 4 documenti (chiave `architecture`).

#### Architecture Documentation

_Fonte: `architecture.md`_

> Nota 2026-10-14 (docs-audit): il diagramma elenca Repositories, Services, Commands e Projections che non esistono in `app/` (cartelle reali: Actions, Adapters, Console, Contracts, Datas, Enums, Events, Exceptions, Filament, Http, Listeners, Models, Providers, Traits, View; `Support` assente, riverificato 2026-10-23). Il modulo non ha un layer Services (regola no-services). Fonte corretta: [README.md](../topics/README.md) e [wiki/concepts/queueable-action-execute-entrypoint.md](../topics/wiki/concepts/queueable-action-execute-entrypoint.md). Contenuto non riscritto, verificare prima di usarlo.

### Architecture Documentation
#### Activity Module Architecture

##### System Overview

The Activity module provides a comprehensive activity logging and event sourcing system for the Laraxot ecosystem. This document describes the module's architecture, components, and design patterns.

##### Core Components

Vedi [wiki/concepts/queueable-action-execute-entrypoint.md](../topics/wiki/concepts/queueable-action-execute-entrypoint.md) per la mappa Actions attuale (no Services layer).

```
Activity Module Architecture
┌─────────────────────────────────────────────────────────────┐
│                     Activity Module                          │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   Models     │  │ Repositories │  │  Services    │       │
│  │              │  │              │  │              │       │
│  │ ActivityLog  │  │ Act

## Activity — architettura BMAD

_Fonte: `bmad/architecture.md`_

# Activity — architettura BMAD

> **SUMMARY**: mappa reale del modulo `Modules/Activity` (alias `activity`): due
> sottosistemi distinti — audit delle azioni utente su Spatie Activity + event
> sourcing, e un visualizzatore dei log di file Laravel — con tre Resource
> Filament, 30 Action e 8 DTO (misura 2026-11-19; 7 DTO del log viewer + `ActivityConfigData`).

## Identita del modulo

Da `module.json`: alias `activity`, `requires: ["Xot", "User"]`, `order: 5`,
priority 0, `minimumCoreVersion 10.0`, `phpVersion ^8.1`. Da `config/config.php`:
rotte abilitate con middleware `web, auth`, navigation `sort: 20`.

## Modelli (`app/Models`)

| Classe | Base | Ruolo |
|---|---|---|
| `Activity` | `Spatie\Activitylog\Models\Activity` (`SpatieActivity`) | una riga di audit per azione su modello; `properties` castata a `SchemalessAttributes` |
| `StoredEvent` | `Spatie\EventSourcing\StoredEvents\Models\EloquentStoredEvent` | evento persistito per replay; `meta_data` schemaless |
| `Snapshot` | `Spatie\EventSourcing\Snapshots\EloquentSnapshot` | snapshot Eloquent per proiezioni |
| `BaseModel` | — | base interna del modulo |
| `TestModel` | — | appoggio ai test (tabella `test_models`, migrazione 2026_03_05) |

Tutti i modelli di dominio usano `Modules\Xot\Models\Traits\HasXotFactory` e una
factory in `database/factories/` (`ActivityFactory`, `SnapshotFactory`,
`StoredEventFactory`). `app/Models/Contracts/ActivityRecorderContract.php`
e il **contratto pubblico** del modulo.

## Contratti e

## Architettura di Larabank con Event Sourcing

_Fonte: `use_cases/bank/architecture.md`_

# Architettura di Larabank con Event Sourcing

## Introduzione

Larabank è un'applicazione di esempio creata da Spatie per illustrare l'uso dell'Event Sourcing in Laravel attraverso aggregate e proiettori. Questa documentazione analizza l'architettura di Larabank per adattarla come caso d'uso nel modulo `Activity`.

## Componenti Principali

### 1. Radice Aggregate: AccountAggregateRoot

La radice aggregate incapsula la logica di business per un conto bancario. Garantisce che le operazioni rispettino le regole definite, come il limite di saldo di -5000.

- **Responsabilità**:
  - Gestione delle transazioni (depositi e prelievi).
  - Verifica dei limiti di saldo.
  - Registrazione degli eventi rilevanti.
- **Eventi Gestiti**:
  - `AccountCreated`
  - `MoneyDeposited`
  - `MoneyWithdrawn`
  - `LimitHit`
  - `LoanProposalSent`

### 2. Eventi

Gli eventi rappresentano azioni significative nel sistema bancario. Ogni evento è immutabile e cattura un cambiamento di stato.

- **AccountCreated**: Registra la creazione di un nuovo conto con un saldo iniziale.
- **MoneyDeposited**: Registra un deposito sul conto.

## 🏗️ Architettura del Modulo <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/architecture.md`_

# 🏗️ Architettura del Modulo <nome progetto>ion Market

## 🌟 Panoramica dell'Architettura

L'architettura del modulo <nome progetto>ion Market è progettata seguendo i principi del **Domain-Driven Design (DDD)** e dell'**Event Sourcing**, garantendo scalabilità, manutenibilità e tracciabilità completa di tutte le operazioni.

## 🧱 Componenti Fondamentali

### 1. Dominio (Domain Layer)

#### Aggregate Roots

##### Market Aggregate
- **Responsabilità**:
  - Gestione del ciclo di vita del mercato (creazione, aggiornamento, chiusura)
  - Validazione delle operazioni in base allo stato corrente
  - Emissione di eventi di dominio
- **Regole di Business**:
  - Un mercato può accettare scommesse solo se nello stato `OPEN`
  - Le quote vengono ricalcolate ad ogni scommessa secondo la regola LMSR (Logarithmic Market Scoring Rule) per garantire prezzi dinamici e liquidità automatica
  - La risoluzione è consentita solo dopo la data di chiusura

##### UserBettingProfile Aggregate
- **Responsabilità**:
  - Gestione del saldo utente
  - Tracciamento delle scommesse attive
  - Validazione della capacità di scommessa

#### Value Objects
```


<a id="architettura-f4e7ac9171"></a>

## Topic architettura

Fonte `wiki/topics/architettura.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic architettura"
type: digest
status: active
qmd: "digest ceiling 100 architettura"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `architettura`).

#### Architettura Bank (Event Sourcing)

_Fonte: `use_cases/bank/architettura.md`_

### Architettura Bank (Event Sourcing)

#### Pattern Principali
- **Event Sourcing**: ogni operazione bancaria (apertura conto, deposito, prelievo, limite raggiunto) è registrata come evento immutabile.
- **Aggregate Root**: la logica di business (es. calcolo saldo, verifica limiti) è centralizzata nell'aggregate del conto.
- **Proiettori**: generano viste di lettura (es. saldo attuale, storico movimenti) a partire dagli eventi.
- **Reattori**: gestiscono effetti collaterali (es. invio email per proposta prestito).

#### Struttura Consigliata
- Modulo Bank con:
  - Aggregate per il conto
  - Eventi: AccountCreated, MoneyAdded, MoneySubtracted, AccountLimitHit, LoanProposed
  - Proiettori per saldo e storico movimenti
  - Reattori per notifiche e automazioni
- Database solo per eventi e proiezioni (nessun dato "di stato" mutabile)
- Test automatici su regole di business e proiezioni

#### Tecnologie
- Laravel
- spatie/laravel-event-sourcing

Questa architettura garantisce coerenza, auditabilità e facilità di estensione.

#### Architettura di un <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/architettura.md`_

### Architettura di un <nome progetto>ion Market

#### Pattern Principali
- **Event Sourcing**: ogni cambiamento di stato è registrato come evento immutabile.
- **Proiezioni**: viste di lettura generate dagli eventi (es. saldo, classifica, storico scommesse).
- **Reattori**: gestiscono effetti collaterali (notifiche, pagamenti, aggiornamento quote).
- **Aggregate Root**: incapsula la logica di business e garantisce la coerenza dello stato.
- **CQRS**: separa le operazioni di scrittura (comandi) da quelle di lettura (query).
- **Bus dei Comandi**: instrada i comandi verso le aggregate root.
- **Oracoli**: servizi che forniscono dati reali (esito eventi) agli smart contract.
- **Microservizi**: ogni dominio (mercato, utente, pagamento) può essere un servizio separato.

#### Struttura Consigliata
- Moduli separati per Activity (mercati), User (utenti), Wallet (pagamenti), Oracle (esiti)
- Event sourcing tramite `spatie/laravel-event-sourcing`
- CQRS e bus dei comandi
- Integrazione con oracoli esterni per la chiusura dei mercati
- Proiezioni ottimizzate per query rapide
- Snapshotting per aggregati con molti eventi

#### Approccio Minimalista e Pragmatico (ispirato a cnastasi/event-sourcing-with-laravel)
- Per PoC/demo, una struttura semplice con pochi context e comandi console è efficace e facilmente testabile.
- **Context**: separare la logica in MarketContext, UserContext, WalletContext, OracleContext.
- **Console Commands**: entrypoint principale per interagire con il dominio (es. `

#### Architettura di uno Shop Event Sourced

_Fonte: `use_cases/shop/architettura.md`_

### Architettura di uno Shop Event Sourced

#### 1. Modularità e Bounded Context
- Ogni dominio (Order, Cart, Product, Payment, Inventory, Customer) è una cartella autonoma.
- Ogni dominio contiene: AggregateRoot, Events, Projectors, Projections, Actions, DTO, State, Exceptions.

#### 2. Event Sourcing
- Ogni cambiamento di stato è un evento immutabile (es. `OrderCreated`, `ProductAddedToCart`).
- Gli eventi sono l'unica fonte di verità: lo stato si ricostruisce dal log eventi.
- **Esempio**:
```php
class OrderCreated extends ShouldBeStored {
    public function __construct(public string $orderUuid, public OrderData $orderData, public Carbon $createdAt) {}
}
```

#### 3. CQRS (Command Query Responsibility Segregation)
- **Comandi**: mutano lo stato (es. `CreateOrder`, `AddProductToCart`).
- **Query**: leggono lo stato (es. `GetOrderDetails`).
- **Pro**: performance, chiarezza, scalabilità.
- **Contro**: maggiore complessità iniziale.

#### 4. Aggregate Root
- Incapsula la logica di business e decide se un evento può essere registrato.
- Garantisce la coerenza delle regole di dominio.
- **Esempio**:
```php
class OrderAggregateRoot extends AggregateRoot {
    public function create(Cart $cart) { ... }
    public function complete(string $invoicePath) { ... }
```
