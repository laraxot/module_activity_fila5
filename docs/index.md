---
title: "Indice documentazione — Modulo Activity"
type: index
status: active
updated: 2026-12-24
tags: [docs, activity]
qmd: "indice documentazione modulo activity architecture naming debt kebab-case"
---

# Indice documentazione — Modulo Activity

Indice per argomento sotto `Modules/Activity/docs/` (755 file `.md` al 2026-09-03). Vedi [docs-health.md](wiki/reference/raccolta-funzionalita.md#docs-health-886fe905e7).
Nomi: kebab-case, senza date nel filename ([55-md-conventions](../../../../bashscripts/docs/prompts/55-md-conventions.md)).

Punti di ingresso: [README.md](README.md) (panoramica e quick start), [purpose.md](wiki/reference/raccolta-funzionalita-parte-a.md#purpose-8379d77865) (perche' il modulo esiste), [philosophy.md](wiki/reference/raccolta-conoscenza-parte-a.md#philosophy-7b0270b522) (audit trail, event sourcing), [rules-index.md](wiki/reference/raccolta-funzionalita-parte-a.md#rules-index-f0aca9f681) (regole operative), [wiki/index.md](wiki/index.md) (second brain: concetti, regole, memorie), [glossary.md](wiki/argomenti/altri-argomenti.md#glossary-d3ab3df725) (termini e classi).

## Key Features
- **Activity Logging**: Automatic logging of user and system activities
- **Audit Trails**: Complete history of changes and actions
- **Event Tracking**: Real-time monitoring of system events
- **Reporting**: Activity reports and analytics
- **Filtering**: Advanced filtering and search capabilities

## Architecture
The module follows the Laraxot architecture principles:
- Extends Xot base classes
- Uses Filament for admin interface
- Implements proper service providers
- Follows DRY/KISS principles

## Core Components

### Models
- `Activity` - Main activity model
- `ActivityLog` - Detailed activity logging

- [architecture.md](wiki/reference/raccolta-architettura.md#architecture-4e03c430fc) — architettura generale del modulo.
- [architecture/structure.md](wiki/reference/raccolta-architettura.md#structure-21124eb80b) — organizzazione interna dettagliata.
- [structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#structure-762facfb81) — nota: contenuto quasi identico a `architecture/structure.md` (stesso titolo "Modulo Activity", 414 vs 413 righe); vedi Storico.
- [architecture-rules.md](wiki/reference/raccolta-architettura.md#architecture-rules-0166b43811) — puntatore alle regole architetturali generali.
- [architecture/dedicated-connection.md](wiki/reference/raccolta-architettura.md#dedicated-connection-59823a1dcb) — pattern corretto per la connessione DB dedicata.
- [contracts-naming.md](wiki/reference/raccolta-architettura.md#contracts-naming-8570a3aea6) — naming e posizionamento dei Contracts.
- [patterns.md](wiki/argomenti/architettura.md#patterns-25969847e2) — pattern architetturali del modulo (PATTERNS.md e' un duplicato per sola maiuscola, vedi Storico).
- [accessor-delegation-pattern.md](wiki/reference/raccolta-architettura.md#accessor-delegation-pattern-015ad1a796) — pattern "sacro" di delega degli accessor.
- [actions-convention.md](wiki/reference/raccolta-architettura.md#actions-convention-cc2493b974) — convenzione Actions (Spatie QueueableAction).
- [queueable-actions.md](wiki/reference/raccolta-architettura.md#queueable-actions-c2ff2aa791) — dottrina Queueable Actions nel modulo.
- [actions/list-log-activities-action.md](wiki/reference/raccolta-architettura.md#list-log-activities-action-6c8a67fd3c) — documentazione completa di `ListLogActivitiesAction`.
- [model-classification.md](wiki/reference/raccolta-architettura.md#model-classification-7fb745de86) — classificazione dei modelli del modulo.
- [model-factory-seeder-audit.md](wiki/reference/raccolta-verifiche-parte-a.md#model-factory-seeder-audit-4aea3aa282) — audit modelli/factory/seeder.
- [third-party-model-patterns.md](wiki/reference/raccolta-architettura.md#third-party-model-patterns-87f4543169) — pattern per modelli di terze parti.
- [business-logic-overview.md](wiki/reference/raccolta-interfaccia.md#business-logic-overview-08162978a7) — panoramica sintetica della business logic.
- [business-logic-analysis.md](wiki/reference/raccolta-funzionalita.md#business-logic-analysis-68cf2e2019) — analisi estesa (392 righe, versione piu' completa; varianti in Storico).
- [module.md](wiki/reference/raccolta-funzionalita.md#module-3ab378938e) — "Modulo Activity - Logging e Event Sourcing" (vedi nota Storico su `module_analysis.md`).
- [module-analysis.md](wiki/reference/raccolta-funzionalita.md#module-analysis-987766f69c) — analisi comprensiva del modulo (contenuto diverso da `module.md`/`module_analysis.md` nonostante il nome simile — collisione di naming, non duplicato di contenuto).
- [module-root-hygiene.md](wiki/reference/raccolta-funzionalita.md#module-root-hygiene-ef8f5449d8) — perche' la root del modulo resta pulita.
- [module-path-assets-resolution.md](wiki/reference/raccolta-diagnostica.md#module-path-assets-resolution-71a5d700b0) — risoluzione path/assets del modulo.
- [anti-pattern-model-env-hack.md](anti-pattern-model-env-hack.md) — anti-pattern: logica env-specifica nei model.
- [anti-pattern-redundant-property-override.md](wiki/reference/raccolta-architettura.md#anti-pattern-redundant-property-override-3c168bc221) — anti-pattern: override ridondante di proprieta'.
- [concepts/xotbase-never-extend-filament.md](wiki/reference/raccolta-interfaccia.md#xotbase-never-extend-filament-3208a4e383) — mai estendere `Filament\*` direttamente, sempre `XotBase*`.
- [_integration/filament.md](wiki/reference/raccolta-interfaccia.md#filament-01dfcca7d5) — nota minima con link esterno di confronto pacchetti activity log.
- [domain-logic.md](wiki/reference/raccolta-funzionalita.md#domain-logic-5dd1b3efa7), [data-models.md](wiki/reference/raccolta-architettura.md#data-models-597474d653), [validation.md](wiki/reference/raccolta-funzionalita-parte-a.md#validation-28249010c9), [integration.md](wiki/reference/raccolta-funzionalita.md#integration-12f4702b8c), [workflows.md](wiki/reference/raccolta-funzionalita-parte-a.md#workflows-56644bf197), [troubleshooting.md](wiki/reference/raccolta-diagnostica.md#troubleshooting-4fdfa57f3f) — placeholder vuoti (solo titolo, nessun contenuto); non cancellati, da popolare o rimuovere in un task dedicato.

### Services
- `ActivityService` - Core activity management logic
- `ActivityLogger` - Activity logging service

## Implementation Guide

### Basic Usage
```php
// Log an activity
activity()->log('User logged in');

- [filament.md](wiki/reference/raccolta-interfaccia.md#filament-d8de7d19cd) — nota minima (2 righe).
- [filament-resources.md](wiki/reference/raccolta-interfaccia.md#filament-resources-6175c283df) — risorse Filament nel modulo (versione piu' estesa, 339 righe; `filament_resources.md` duplicato in Storico).
- [filament-resource-guidelines.md](wiki/reference/raccolta-interfaccia.md#filament-resource-guidelines-cacbc45fe3) — linee guida risorse (versione piu' estesa, 221 righe; varianti in Storico).
- [filament-5-nested-resources-complete-guide.md](wiki/reference/raccolta-interfaccia.md#filament-5-nested-resources-complete-guide-48dfa34323) — guida completa risorse annidate Filament 5.x.
- [filament-5-nested-resources.md](wiki/reference/raccolta-interfaccia.md#filament-5-nested-resources-3e7a5637b0) — guida piu' breve, stesso argomento (da valutare fusione con la guida completa, non e' un duplicato letterale).
- [nested-resources.md](wiki/reference/raccolta-funzionalita.md#nested-resources-86d5902fb4) — guida implementazione risorse annidate.
- [filament-table-architecture.md](wiki/reference/raccolta-interfaccia.md#filament-table-architecture-6fd8db3506) — la tabella si configura nella classe Table, non nella Page.
- [filament-actions-usage.md](wiki/reference/raccolta-interfaccia.md#filament-actions-usage-aa6ebdd4db) — uso delle Filament Actions nel modulo.
- [filament5-pattern-migration.md](wiki/reference/raccolta-interfaccia.md#filament5-pattern-migration-898bc69744) — migrazione pattern verso Filament 5.
- [migration-filament.md](wiki/reference/raccolta-interfaccia.md#migration-filament-c0862b262b) / [migration-filament-4.md](wiki/reference/raccolta-interfaccia.md#migration-filament-c0862b262b) / [migrazione-filament.md](wiki/reference/raccolta-interfaccia.md#migrazione-filament-73d39e7ad7) / [migrazione-filament-4.md](wiki/reference/raccolta-interfaccia.md#migrazione-filament-73d39e7ad7) — stub quasi vuoti (6-7 righe) su migrazione Filament 4; contenuto reale nella guida `guida-migrazione-step-by-step.md`.
- [guida-migrazione-step-by-step.md](wiki/reference/raccolta-conoscenza-parte-a.md#guida-migrazione-step-by-step-43b16640f8) — guida step-by-step migrazione Filament 4.
- [filament-version.md](wiki/reference/raccolta-interfaccia.md#filament-version-da0eaa2acc) — dichiarazione versione Filament del modulo.
- [filament-errors.md](wiki/reference/raccolta-interfaccia.md#filament-errors-43c87feda9) — errori comuni Filament (versione piu' estesa, 330 righe; varianti in Storico).
- [filament/errors/label-usage-error.md](wiki/reference/raccolta-interfaccia.md#label-usage-error-7c898b6f6b) — mai usare `->label()` nei componenti Filament.
- [filament/errors/static-instance-method-incompatibility.md](wiki/reference/raccolta-interfaccia.md#static-instance-method-incompatibility-a1f0f3bdcf) — incompatibilita' metodi statici/istanza in Filament.
- [bugfix-filament-facade-namespace.md](wiki/reference/raccolta-interfaccia.md#bugfix-filament-facade-namespace-a3b8c38b12) — bugfix namespace facade Filament.
- [bugfix-getTablePage-mixed-return.md](wiki/argomenti/errori-risolti.md#bugfix-gettablepage-mixed-return-c4942be2ce) — bugfix `getTablePage()` ritorna `mixed` (PHPStan).
- [bugfix-getUrl-signature-mismatch.md](wiki/argomenti/errori-risolti.md#bugfix-geturl-signature-mismatch-96a111e9db) — bugfix signature `getUrl()` + drift enum/colonne.
- [filament/filament-v4-icon-size-fix.md](wiki/reference/raccolta-interfaccia.md#filament-v4-icon-size-fix-aca2c21e98) — fix dimensione icone Filament v4 (versione piu' estesa 138 righe; varianti in Storico).
- [filament/filament-v4-upgrade-documentation.md](filament/filament-v4-upgrade-documentation.md) — upgrade Filament v4 (varianti in Storico).
- [filament/archive/filament-v4-icon-size-fix.md](wiki/reference/raccolta-interfaccia.md#filament-v4-icon-size-fix-aca2c21e98), [filament/archive/filament-v4-upgrade.md](wiki/reference/raccolta-interfaccia.md#filament-v4-upgrade-7cbe068361) — copie archiviate degli stessi documenti (vedi Storico).
- [list-log-activities-improvements.md](wiki/reference/raccolta-funzionalita.md#list-log-activities-improvements-4f68f8b8a2) — miglioramenti UI/UX di `ListLogActivities` (2025-12-04).
- [activity-log-ui-improvements.md](wiki/reference/raccolta-funzionalita.md#activity-log-ui-improvements-f935a80525) — riepilogo miglioramenti UI/UX log attivita' (documento distinto dal precedente, sovrapposizione di argomento non di contenuto).
- [ui-ux/activity-log-enhancement.md](wiki/reference/raccolta-funzionalita-parte-a.md#activity-log-enhancement-551cbaba5c) — enhancement UI/UX log attivita'.

## Report PDF e grafici (JpGraph / html2pdf / chart widget)

- [activity-pdf-reports.md](wiki/reference/raccolta-funzionalita.md#activity-pdf-reports-d7810a19ab) — report PDF del log attivita'.
- [html2pdf/index.md](wiki/reference/raccolta-funzionalita.md#index-186cf443ba) — indice pacchetto html2pdf.
- [html2pdf/usage.md](wiki/reference/raccolta-funzionalita.md#usage-d586d31a41), [html2pdf/advanced.md](wiki/reference/raccolta-funzionalita.md#advanced-6832084d7e), [html2pdf/laravel.md](wiki/reference/raccolta-funzionalita.md#laravel-fcf9868e36), [html2pdf/SECURITY.md](wiki/reference/raccolta-sicurezza.md#security-dec9d5b1ab), [html2pdf/styling.md](wiki/reference/raccolta-funzionalita.md#styling-b6f1fd2379) — guide specifiche html2pdf.
- [charts/README.md](wiki/reference/raccolta-interfaccia.md#readme-eb42cbabeb) — integrazione widget Filament per i grafici.
- [dual-label-chart-widget-implementation.md](wiki/reference/raccolta-interfaccia.md#dual-label-chart-widget-implementation-bb57a3d079) — analisi qualita' `SimpleChartWidget` a doppia etichetta.
- [simplechartwidget-problems-analysis.md](wiki/reference/raccolta-interfaccia.md#simplechartwidget-problems-analysis-8f98de9ee1) — analisi problemi/miglioramenti UI/UX `SimpleChartWidget`.
- [simplechartwidget-quality-analysis.md](wiki/reference/raccolta-verifiche-parte-b.md#simplechartwidget-quality-analysis-03be3da0f2) — stub puntatore a documentazione condivisa Themes (vedi sezione puntatori).
- [jpgraph-guide.md](wiki/reference/raccolta-conoscenza-parte-a.md#jpgraph-guide-e18a25a590) — guida JpGraph 4.4.2.
- [jpgraph-class-reference-comprehensive-analysis.md](wiki/reference/raccolta-architettura.md#jpgraph-class-reference-comprehensive-analysis-45639cae85) — riferimento classi JpGraph.
- [jpgraph.md](wiki/reference/raccolta-funzionalita.md#jpgraph-f919268e2f) — stub puntatore a documentazione condivisa Themes.

## Event sourcing — teoria e pattern generali

- [module.md](wiki/reference/raccolta-funzionalita.md#module-3ab378938e) — vedi sopra (logging + event sourcing).
- [event-sourcing-duplicate.md](wiki/reference/raccolta-funzionalita.md#event-sourcing-duplicate-9239194b37) — "Event Sourcing in Laravel" (nome storico "duplicate" ma e' l'unica versione con contenuto reale; `event-sourcing.md` e' uno stub puntatore, vedi Storico).
- [event_sourcing_examples.md](wiki/reference/raccolta-funzionalita.md#event-sourcing-examples-21613d9513) — esempi pratici di event sourcing per healthcare (`event-sourcing-examples-duplicate.md` identico, vedi Storico).
- [event_sourcing_introduction.md](wiki/reference/raccolta-funzionalita.md#event-sourcing-introduction-3c57e53df0) — introduzione event sourcing (`event-sourcing-introduction-duplicate.md` variante, vedi Storico).
- [advanced-event-sourcing-patterns.md](wiki/reference/raccolta-architettura.md#advanced-event-sourcing-patterns-7d105d0e06) — pattern avanzati per applicazioni healthcare (versione piu' estesa 224 righe; 4 varianti quasi identiche in Storico).
- [advanced-event-sourcings.md](wiki/reference/raccolta-funzionalita.md#advanced-event-sourcings-4e3026aee9) — variante con titolo identico ma nome file diverso (non intercettata dal raggruppamento automatico; contenuto da confrontare con `advanced-event-sourcing-patterns.md`).
- [guides/archive/event-sourcing.md](guides/archive/event-sourcing.md) — guida completa event sourcing, archiviata (`guides/event-sourcing.md` e `guides/event_sourcing.md` sono stub puntatori vuoti, vedi Storico).

## Casi d'uso Event Sourcing (approfondimenti didattici)

Tre alberi di documentazione paralleli e autoconclusivi, ciascuno con proprio indice.
Ogni albero ha una **doppia serie di file**: una numerata (`01-introduzione.md`,
`02-architettura.md`, ...) pensata come ordine di lettura, e una serie di alias senza
numero con contenuto quasi identico (`introduzione.md`, `architettura.md`, ...). La
serie numerata e' quella da considerare canonica per la lettura sequenziale; gli alias
sono elencati nello Storico.

- [use_cases/bank/README.md](wiki/reference/raccolta-funzionalita-parte-a.md#readme-444aeaf33a) e [use_cases/bank/index.md](wiki/reference/raccolta-funzionalita-parte-a.md#index-584e71d7e8) — Larabank: caso d'uso bancario con event sourcing (aggregate, projectors, eventsauce).
- [use_cases/prediction_market/README.md](wiki/reference/raccolta-funzionalita-parte-a.md#readme-aefc7e9958) e [use_cases/prediction_market/index.md](wiki/reference/raccolta-funzionalita-parte-a.md#index-c41223de82) — prediction market, LMSR, architettura a moduli vs domain.
- [use_cases/shop/README.md](wiki/reference/raccolta-funzionalita-parte-a.md#readme-3e3fefbc52) e [use_cases/shop/index.md](wiki/reference/raccolta-funzionalita-parte-a.md#index-80d6835213) — carrello della spesa event sourced, confronto `laravel-shop-main` vs `command-bus`.
- [use-cases/tracking-email-sent-schede.md](wiki/reference/raccolta-funzionalita-parte-a.md#tracking-email-sent-schede-5e531aebd7) — caso d'uso: tracking invio email per schede di valutazione (nota: cartella singolare `use-cases/`, distinta da `use_cases/`).

## Testing

- [testing.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-c7f6993de0) — documentazione testing generale del modulo.
- [testing-guidelines.md](testing-guidelines.md) — linee guida testing.
- [testing-rules.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-rules-8ae8bc8cc1) — riepilogo regole di testing.
- [testing-coverage-policy.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-coverage-policy-cea5b8c103) — policy di coverage.
- [testing-strategy-implementation.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-strategy-implementation-ccb60761db) — implementazione strategia di test.
- [testcase.md](wiki/reference/raccolta-verifiche-parte-b.md#testcase-2a7a4d73f1) — configurazione TestCase.
- [testing/no-refresh-database-policy.md](wiki/reference/raccolta-verifiche-parte-b.md#no-refresh-database-policy-fcbe504151) — policy: mai `RefreshDatabase` nei test.
- [testing/snapshot-testing-patterns.md](wiki/reference/raccolta-verifiche-parte-b.md#snapshot-testing-patterns-a7746c2993) — pattern di snapshot testing.
- [testing/testing-connection-hack.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-connection-hack-2df9969402) — hack di connessione nei test dei model Activity.
- [testing/test-naming-convention.md](wiki/reference/raccolta-verifiche-parte-b.md#test-naming-convention-e7c33f9a06) — convenzione di naming dei file di test.
- [architecture/testing-structure-login-analysis.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-structure-login-analysis-6cb21277c1) — analisi struttura test di login (contenuto quasi identico a `testing-structure-login-analysis.md` in root, vedi Storico).
- [brainstorm-testcase-architecture.md](wiki/reference/raccolta-verifiche-parte-b.md#brainstorm-testcase-architecture-685e751ebe) — brainstorm architettura TestCase per moduli Laravel (variante `-2026-06-10` in Storico).
- [testcase-sqlite-to-mysql-fix.md](wiki/reference/raccolta-verifiche-parte-b.md#testcase-sqlite-to-mysql-fix-8e21309e55) — fix passaggio SQLite→MySQL nei test.
- [testing-testcase-database-connection-fix.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-testcase-database-connection-fix-e9bff7812a) — fix configurazione connessione DB in TestCase.
- [aws-test-vs-database-connection.md](wiki/reference/raccolta-verifiche-parte-b.md#aws-test-vs-database-connection-e3bc93cbe4) — bugfix test AWS vs configurazione connessione DB.
- [snapshot-test-fix.md](wiki/reference/raccolta-verifiche-parte-b.md#snapshot-test-fix-b28ad82142) — fix test di business logic su snapshot.
- [stored-event-test-fix.md](wiki/reference/raccolta-verifiche-parte-b.md#stored-event-test-fix-78ed54ea19) — fix test business logic su `StoredEvent`.
- [test-errors.md](wiki/reference/raccolta-verifiche-parte-b.md#test-errors-7572cee226) / [testing-errors-fixes.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-errors-fixes-ada1cb5193) — errori di test e correzioni.
- [testing-phpstan-progress.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-phpstan-progress-a1645d1d0d) — avanzamento PHPStan lato test.
- [tests/phpstan-pest-fixes.md](tests/phpstan-pest-fixes.md) — risoluzione errori PHPStan nei test Pest.
- [factory-coverage-report.md](wiki/reference/raccolta-verifiche-parte-a.md#factory-coverage-report-7f4ca4332f) — copertura delle factory.
- [coverage-analysis.md](wiki/reference/raccolta-verifiche-parte-b.md#coverage-analysis-b15066dfa2), [coverage-plan.md](wiki/reference/raccolta-verifiche-parte-a.md#coverage-plan-b20a86f68f), [coverage-status.md](wiki/reference/raccolta-verifiche-parte-a.md#coverage-status-354bae70c1), [coverage-coordination-workflow.md](wiki/reference/raccolta-verifiche-parte-b.md#coverage-coordination-workflow-a93d6cc006) — analisi, piano e stato coverage.
- [coverage.md](wiki/reference/raccolta-verifiche-parte-a.md#coverage-24dc28a0db) — nota di sessione PHPStan 2026-09-02 (contiene anche un puntatore boilerplate a Themes; il contenuto rilevante e' la nota di sessione in fondo al file).
- [coverage-full.md](coverage-full.md) — output esteso (2930 righe) di una run di coverage/PHPStan; da trattare come log grezzo, non come guida.
- [coverage-clean.md](wiki/reference/raccolta-verifiche-parte-b.md#coverage-clean-986e892a42) / [coverage_clean.md](wiki/reference/raccolta-verifiche-parte-a.md#coverage-clean-cebbcbcd71) — varianti dello stesso log ripulito (vedi Storico).
- [login-test-implementation-summary.md](wiki/reference/raccolta-verifiche-parte-a.md#login-test-implementation-summary-8f3c0acef6) — login test implementation summary (versione piu' estesa 429 righe; 4 varianti in Storico).
- [testing-structure-login-analysis.md](wiki/reference/raccolta-verifiche-parte-b.md#testing-structure-login-analysis-6c5f1c85a9) — vedi sopra.

## Qualita' del codice, PHPStan, PHPMD

- [phpstan-compliance.md](phpstan-compliance.md) e [wiki/concepts/phpstan-compliance.md](wiki/concepts/phpstan-compliance.md) — stato compliance Level 10 (due documenti distinti, uno nel wiki con piu' dettaglio tipizzazione).
- [phpstan-compliance-status.md](phpstan-compliance-status.md) — stato compliance Level 10.
- [phpstan-quality-rules.md](phpstan-quality-rules.md) — regole di qualita' PHPStan.
- [phpstan-analysis.md](phpstan-analysis.md) — analisi PHPStan generale del modulo.
- [phpstan-analysis-activity.md](phpstan-analysis-activity.md) — analisi PHPStan specifica Activity.
- [phpstan-ignore-audit.md](phpstan-ignore-audit.md) — audit degli `@phpstan-ignore`.
- [phpstan-errors.md](phpstan-errors.md), [phpstan-findings.md](phpstan-findings.md) — errori e findings PHPStan.
- [phpstan-errors-activitylogger-analysis.md](phpstan-errors-activitylogger-analysis.md), [phpstan-errors-activitylogger.md](phpstan-errors-activitylogger.md), [phpstan-errors-activitylogger-reasoning.md](phpstan-errors-activitylogger-reasoning.md) — tre documenti distinti (analisi, sintesi, ragionamento) sugli stessi errori in `ActivityLogger.php`.
- [phpstan-syntax-fixes.md](phpstan-syntax-fixes.md), [phpstan-baseline-fixes.md](phpstan-baseline-fixes.md), [phpstan-complete-fixes.md](phpstan-complete-fixes.md), [phpstan-tests-corrections.md](phpstan-tests-corrections.md) — correzioni per area.
- [phpstan-override-fix-roadmap.md](phpstan-override-fix-roadmap.md), [phpstan-roadmap.md](phpstan-roadmap.md), [phpstan-stabilization.md](phpstan-stabilization.md) — roadmap di stabilizzazione.
- [wiki/concepts/phpstan-module-config-zero.md](wiki/concepts/phpstan-module-config-zero.md), [wiki/concepts/phpstan-pest-discipline.md](wiki/concepts/phpstan-pest-discipline.md) — regole PHPStan modulo/config e disciplina Pest.
- [wiki/concepts/pest-bootstrap-extend-ignore.md](wiki/reference/raccolta-verifiche-parte-b.md#pest-bootstrap-extend-ignore-7242c43c76) — bootstrap Pest con `pest()->extend()` e ignore inline.
- Cronologia interventi PHPStan (snapshot puntuali, non duplicati tra loro): [phpstan-activity-fix.md](phpstan-activity-fix.md), [phpstan-analysis-november.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-analysis-november-e8eff6f447), [phpstan-compliance-dec.md](phpstan-compliance-dec.md), [phpstan-corrections-january.md](phpstan-corrections-january.md), [phpstan-corrections.md](phpstan-corrections.md), [phpstan-fixes.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-90094e7873), [phpstan-fixes-1.md](phpstan-fixes-correzioni-modulo-activity.md), [phpstan-fixes-activity.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-activity-eb871c5d19), [phpstan-fixes-activity-1.md](phpstan-fixes-activity-correzioni-modulo.md).
- [phpmd-analysis.md](wiki/reference/raccolta-verifiche-parte-a.md#phpmd-analysis-0b5f6ff266) — analisi e fix PHPMD (PHPMD-ANALYSIS.md duplicato maiuscolo, vedi Storico).
- [phpmd-fixes.md](wiki/reference/raccolta-verifiche-parte-a.md#phpmd-fixes-9f4c35e87d), [phpmd-errors.md](wiki/reference/raccolta-verifiche-parte-a.md#phpmd-errors-7a22ebb6fa) — fix ed errori PHPMD.
- [phpinsights-errors.md](wiki/reference/raccolta-verifiche-parte-a.md#phpinsights-errors-7cd89d4a01) — errori PHPInsights.
- [cyclomatic-complexity-report.md](wiki/reference/raccolta-funzionalita.md#cyclomatic-complexity-report-021c74e22e) — report complessita' ciclomatica.
- [code-quality-analysis.md](wiki/reference/raccolta-verifiche-parte-b.md#code-quality-analysis-b338575519) — analisi qualita' del codice (versione piu' estesa 818 righe; varianti in Storico).
- [code-quality-improvement-report.md](wiki/reference/raccolta-verifiche-parte-b.md#code-quality-improvement-report-60ee276c3c), [code-quality-report.md](wiki/reference/raccolta-verifiche-parte-b.md#code-quality-report-8a6fa1e0a7) — report di miglioramento qualita'.
- [code-redundancy-audit.md](wiki/reference/raccolta-verifiche-parte-b.md#code-redundancy-audit-a490640bbe) — audit ridondanza codice.
- [duplicate-methods-analysis.md](wiki/reference/raccolta-funzionalita.md#duplicate-methods-analysis-2ce5b65c3c) — analisi metodi duplicati (documento principale in inglese).
- [metodi-duplicati-analisi.md](wiki/reference/raccolta-funzionalita.md#metodi-duplicati-analisi-aba23186d4) — "SUPER MUCCA EDITION", 1098 righe, versione piu' estesa dell'analisi in italiano (varianti in Storico).
- [duplicate_methods.md](wiki/reference/raccolta-funzionalita.md#duplicate-methods-c6d1b33d8d), [duplicate-methods-report.md](wiki/reference/raccolta-funzionalita.md#duplicate-methods-report-d6ff6cdb6d) — report correlati su metodi con nome duplicato nei moduli/temi.
- [wiki/concepts/duplicate-method-bodies.md](wiki/reference/raccolta-conoscenza-parte-a.md#duplicate-method-bodies-c883e659c6), [wiki/concepts/method-name-homonyms.md](wiki/reference/raccolta-conoscenza-parte-a.md#method-name-homonyms-baee367848) — censimento corpi/metodi omonimi (wiki, piu' recenti).
- [redundancy-audit.md](wiki/reference/raccolta-verifiche-parte-b.md#redundancy-audit-f3b78cc8fc) — audit ridondanza 2026-05-21 (`redundancy-audit-activity.md` e' lo stesso contenuto con nome datato, vedi Storico).
- [copilot-redundancy-audit.md](wiki/reference/raccolta-verifiche-parte-b.md#copilot-redundancy-audit-62abfb03e3) — audit ridondanza (variante `-2026-05-25` identica, vedi Storico).
- [consolidation-analysis.md](wiki/argomenti/documentazione-e-agenti.md#consolidation-analysis-5b8ef33d44) — analisi di consolidamento (CONSOLIDATION_ANALYSIS.md duplicato maiuscolo, vedi Storico).
- [dry-kiss-analysis.md](wiki/reference/raccolta-funzionalita.md#dry-kiss-analysis-91afb28b93) — analisi DRY & KISS (varianti `-latest`/`-.md` identiche, vedi Storico).
- [dry-kiss.md](wiki/reference/raccolta-funzionalita.md#dry-kiss-ed9fed8ff9) — versione piu' corta, stesso argomento.
- [ottimizzazioni-dry-kiss.md](wiki/reference/raccolta-funzionalita.md#ottimizzazioni-dry-kiss-bc9cb8fe60) — ottimizzazioni DRY+KISS (documento distinto, piu' esteso).
- [optimization-analysis.md](wiki/reference/raccolta-funzionalita.md#optimization-analysis-ef2845b0e8), [analisi-ottimizzazioni.md](wiki/reference/raccolta-funzionalita.md#analisi-ottimizzazioni-5ab2c2afd0), [ottimizzazioni-correzioni.md](wiki/reference/raccolta-funzionalita.md#ottimizzazioni-correzioni-7ef73e62af), [modules-optimization-analysis.md](wiki/reference/raccolta-funzionalita.md#modules-optimization-analysis-c0f55b25c0) — quattro audit di ottimizzazione distinti nel tempo, forte sovrapposizione tematica ma non identici: candidati a consolidamento futuro (vedi `task-consolidare-documentazione.md`).
- [bottlenecks.md](wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51) — colli di bottiglia e soluzioni.
- [query-optimization-analysis.md](wiki/reference/raccolta-funzionalita-parte-a.md#query-optimization-analysis-54448bb92d) — nota: file quasi vuoto (7 righe); il contenuto reale (316 righe) e' in `query_optimization_analysis.md` (vedi Storico).
- [logging-optimization.md](wiki/reference/raccolta-funzionalita.md#logging-optimization-82700c0f91) — ottimizzazione logging (`logging_optimization.md` e' uno stub puntatore vuoto, vedi Storico).
- [quality-analysis/activity-module-quality-report.md](wiki/reference/raccolta-verifiche-parte-b.md#activity-module-quality-report-dc85b431aa) — report qualita' modulo.
- [quality-audit.md](wiki/reference/raccolta-verifiche-parte-b.md#quality-audit-4f847766f7) — audit di qualita'.
- [quality_report.md](wiki/argomenti/qualita-del-codice.md#quality-report-cafe163515) — quality report (QUALITY_REPORT.md duplicato maiuscolo, vedi Storico).
- [quality-status.md](wiki/reference/raccolta-verifiche-parte-b.md#quality-status-ffc3f94bc5) — stato qualita' novembre 2025 (`quality-status-.md` identico, `quality-status-activity-module-november.md` quasi identico, `quality-status-nov.md` e' stub puntatore vuoto; vedi Storico).
- [psr4-autoloading-fix.md](wiki/reference/raccolta-funzionalita-parte-a.md#psr4-autoloading-fix-51dce86ef5) — fix compliance PSR-4.
- [case-variant-collisions.md](wiki/reference/raccolta-funzionalita.md#case-variant-collisions-c048a665e8) — collisioni di nome file per sola differenza di maiuscole nel codice PHP del modulo (documento gemello di questo problema, ma sui sorgenti, non sui docs).
- [ponytail-audit-over-engineering.md](wiki/reference/raccolta-verifiche-parte-b.md#ponytail-audit-over-engineering-3b0962b141) e [wiki/concepts/ponytail-audit.md](wiki/reference/raccolta-verifiche-parte-b.md#ponytail-audit-d481ec70c6) — audit over-engineering.

## Errori noti e troubleshooting

- [errors-and-fixes.md](wiki/reference/raccolta-diagnostica.md#errors-and-fixes-90873155ea) — errori rilevati e soluzioni.
- [errori/attributerawvalues-null-firstorcreate.md](wiki/reference/raccolta-diagnostica.md#attributerawvalues-null-firstorcreate-034724d6c9) — errore `attributeRawValues` null durante `firstOrCreate`.
- [errori/duplicate-entry-accessor-save.md](wiki/reference/raccolta-diagnostica.md#duplicate-entry-accessor-save-9774726864) — errore duplicate entry durante l'activity log.
- [errori/modulo-disabilitato.md](wiki/reference/raccolta-diagnostica.md#modulo-disabilitato-24aaa2d565) — errore modulo Activity disabilitato.
- [errori/no-hint-path-defined.md](wiki/reference/raccolta-diagnostica.md#no-hint-path-defined-52f4bfed30) — errore "No hint path defined for [activity]".
- [errori/route-method-does-not-exist.md](wiki/reference/raccolta-diagnostica.md#route-method-does-not-exist-9f7e4c603b) — errore `::route` non esiste.
- [troubleshooting/properties-vuote-activity-log.md](wiki/reference/raccolta-diagnostica.md#properties-vuote-activity-log-d0e8b02755) — troubleshooting properties vuote nel log.
- [filament-errors.md](wiki/reference/raccolta-interfaccia.md#filament-errors-43c87feda9) — vedi sezione Filament.
- [codex-error-fix.md](wiki/reference/raccolta-diagnostica.md#codex-error-fix-f27ee691d0) — stub puntatore a documentazione condivisa Themes.
- [wiki/troubleshooting/git-push-dual-remote.md](wiki/reference/raccolta-strumenti.md#git-push-dual-remote-e68cf03e81) — troubleshooting push su doppio remote.

## Roadmap e prodotto

- [roadmap/README.md](wiki/reference/raccolta-storie-e-requisiti.md#readme-c274e4859c) — roadmap del modulo (entry point principale).
- [roadmap.md](wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4) — "Roadmap Modulo Activity - Audit Trail & Intelligence" (documento distinto).
- [roadmap-vision.md](wiki/reference/raccolta-storie-e-requisiti.md#roadmap-vision-8f3d56feca) — roadmap completa 2026 (527 righe).
- [roadmap-miglioramenti.md](wiki/reference/raccolta-storie-e-requisiti.md#roadmap-miglioramenti-0dec695414), [cosa-migliorare.md](wiki/reference/raccolta-funzionalita.md#cosa-migliorare-ba0501b14d) — cosa migliorare (visione).
- [roadmap-and-issues.md](wiki/reference/raccolta-storie-e-requisiti.md#roadmap-and-issues-94626972c0) — roadmap e ottimizzazioni.
- [roadmap/index.md](wiki/argomenti/prodotto-e-roadmap.md#index-b9770007b1) — indice della serie numerata `roadmap/01-current-state.md` … `roadmap/05-risks.md` (`roadmap/00-index.md` e' duplicato, vedi Storico). La serie numerata ha alias senza numero con contenuto identico (`roadmap/current-state.md`, `roadmap/goals.md`, `roadmap/workstreams.md`, `roadmap/milestones.md`, `roadmap/risks.md`, `roadmap/now.md`, `roadmap/next.md`, `roadmap/later.md`, `roadmap/overview.md`) — vedi Storico.
- [roadmap/legacy-roadmap.md](wiki/reference/raccolta-storie-e-requisiti.md#legacy-roadmap-9e5b0f5a5c) — roadmap legacy, gia' marcata come tale.
- [roadmap/acceptance-criteria.md](wiki/reference/raccolta-storie-e-requisiti.md#acceptance-criteria-74aafe3c5f), [roadmap/dependencies.md](wiki/reference/raccolta-storie-e-requisiti.md#dependencies-2a44bdd0ac), [roadmap/metrics.md](wiki/reference/raccolta-storie-e-requisiti.md#metrics-385ed1e6f5), [roadmap/phases.md](wiki/reference/raccolta-storie-e-requisiti.md#phases-81f59e1e87), [roadmap/quality.md](wiki/reference/raccolta-storie-e-requisiti.md#quality-15f87b2da9), [roadmap/vision.md](wiki/reference/raccolta-storie-e-requisiti.md#vision-319851775c) — sezioni tematiche della roadmap.
- `roadmap/tasks/` (enhanced-activity-filtering, gdpr-compliance-enhancement, realtime-monitoring-dashboard): i tre file non esistono piu' (rimossi nel commit `7e00cedf` del 2026-10-08, verificato 2026-10-14); recuperabili con `git show 7e00cedf^:docs/roadmap/tasks/<nome>.md`.
- [development/roadmap.md](wiki/reference/raccolta-storie-e-requisiti.md#roadmap-9733d1b51b) — roadmap orientata allo sviluppo (documento distinto da `roadmap/README.md`).
- [stabilization-roadmap.md](wiki/reference/raccolta-storie-e-requisiti.md#stabilization-roadmap-fbe04c47fa) — roadmap di stabilizzazione.
- [prd.md](wiki/reference/raccolta-funzionalita.md#prd-6e41214146) — PRD del modulo.
- [product-requirements.md](wiki/reference/raccolta-funzionalita.md#product-requirements-5109dfdff4) — product requirements document esteso.
- [product-roadmap.md](wiki/reference/raccolta-storie-e-requisiti.md#product-roadmap-9f2205f37a) — product roadmap (product_roadmap.md/product_roadmap.md duplicati, vedi Storico).
- [product-strategy.md](wiki/reference/raccolta-funzionalita.md#product-strategy-cf7b020e8f) — product strategy (varianti maiuscole/underscore in Storico).
- [product-launch-plan.md](wiki/reference/raccolta-funzionalita.md#product-launch-plan-bcc5aa03ad) — piano di lancio (varianti in Storico).
- [launch-plan.md](wiki/reference/raccolta-funzionalita.md#launch-plan-022a725e18) — piano di lancio sintetico (documento distinto, molto piu' corto).
- [tech-spec.md](wiki/reference/raccolta-funzionalita-parte-a.md#tech-spec-f13ef1e743) — technical specification (TECH_SPEC.md duplicato maiuscolo, vedi Storico).
- [sprint-planning-meeting.md](wiki/reference/raccolta-storie-e-requisiti.md#sprint-planning-meeting-44941cb7d2) — verbale sprint planning.
- [sprint_planning.md](wiki/reference/raccolta-storie-e-requisiti.md#sprint-planning-785295358b) — sprint planning esteso (sprint_planning.md duplicato, `sprint-planning.md` e' una versione molto piu' corta dello stesso argomento, vedi Storico).
- [user-research.md](wiki/reference/raccolta-funzionalita-parte-a.md#user-research-5e269cacf7) / [user_research.md](wiki/reference/raccolta-funzionalita-parte-a.md#user-research-48c8d57f4a) — user research (versione estesa in underscore, 101 righe; vedi Storico).
- [release-marketing-standard.md](wiki/reference/raccolta-funzionalita-parte-a.md#release-marketing-standard-742b16730d) — standard release/README marketing.
- [readme-en.md](wiki/reference/raccolta-funzionalita-parte-a.md#readme-en-38825943c4) — presentazione in inglese del modulo.
- [readme-update.md](wiki/reference/raccolta-funzionalita-parte-a.md#readme-update-4f040510e7) — aggiornamento README, sezione testing (readme_update.md duplicato, vedi Storico).

## BMAD — Epic e Story

- [epics/activity-epics-and-stories.md](wiki/reference/raccolta-storie-e-requisiti.md#activity-epics-and-stories-382b968c79) — epic e user story del modulo.
- [stories/01.08.connection-property-safety.story.md](stories/01.08.connection-property-safety.story.md)
- [stories/16-3-restore-corrupted-var-docblocks.md](stories/16-3-restore-corrupted-var-docblocks.md)
- [stories/3.7.gdpr-export.story.md](stories/3.7.gdpr-export.story.md)
- [stories/3.10.activity-pest-extend-bootstrap.story.md](stories/3.10.activity-pest-extend-bootstrap.story.md)
- [stories/4.1.immutable-activity-log.story.md](stories/4.1.immutable-activity-log.story.md)
- [stories/4.2.activity-retention-archive.story.md](stories/4.2.activity-retention-archive.story.md)
- [stories/4.6.dpo-signoff-evidence.story.md](stories/4.6.dpo-signoff-evidence.story.md)
- [stories/6.4.cleanup-policy-archive-scheduling.story.md](stories/6.4.cleanup-policy-archive-scheduling.story.md)
- [stories/7.1.phpstan-activity-contracts.story.md](stories/7.1.phpstan-activity-contracts.story.md)
- [stories/0035-phpstan-test-harness-contracts.story.md](stories/0035-phpstan-test-harness-contracts.story.md)
- [stories/9.1.fix-connection-property-removed.story.md](stories/9.1.fix-connection-property-removed.story.md)
- [stories/0001-docs-index-audit.story.md](stories/0001-docs-index-audit.story.md) — questo task (audit indice docs).
- [stories/0009-blade-i18n-no-hardcoded-text.story.md](stories/0009-blade-i18n-no-hardcoded-text.story.md) — niente testi fissi nelle Blade: chiavi `activity::` in it, en, de, es.

## Task e backlog dettagliato

- `tasks/` (36 file: `tasks-index.md`, `001`..`005`, `activity-ai-detection`, `activity-filament-v5`, `cleanup-activity-docs`, `documentation/*`, `features/*`, `refactoring/*`, `testing/*`): la cartella non contiene piu' nessun `.md` (rimossa nel commit `7e00cedf` del 2026-10-08, verificato 2026-10-14; resta un solo file `.lock`). Ogni file e' recuperabile con `git show 7e00cedf^:docs/tasks/<percorso>`. I link a questi file sono stati tolti da questo elenco.
- [task-consolidare-documentazione.md](wiki/reference/raccolta-funzionalita-parte-a.md#task-consolidare-documentazione-1646e9da81) — task gemello nella root di `docs/` (30% completo secondo il file stesso).
- [task-migliorare-report-pdf.md](wiki/reference/raccolta-funzionalita-parte-a.md#task-migliorare-report-pdf-0693d0cc5f), [task-ridurre-phpstan-test.md](wiki/reference/raccolta-verifiche-parte-b.md#task-ridurre-phpstan-test-657daf689c) — altri task nella root di `docs/`.

Le voci `tasks/` rimosse sopra avevano lo stesso template ma contenuto distinto; i tre file `task-*.md` della radice di `docs/` esistono ancora.

## Wiki (second brain del modulo)

Il modulo mantiene un "second brain" strutturato sotto `wiki/`, con proprio indice
tematico gia' mantenuto: [wiki/index.md](wiki/index.md) (concetti, regole, memorie,
troubleshooting, integrazioni, fonti). Punti di rilievo:

- [wiki/README.md](wiki/README.md) — introduzione al wiki di modulo.
- [wiki/overview.md](wiki/reference/raccolta-interfaccia.md#overview-a7c4ded483), [wiki/overviews/completion-status.md](wiki/reference/raccolta-interfaccia.md#completion-status-3b20579c65) — panoramica e stato di completamento.
- [wiki/concepts/index.md](wiki/reference/raccolta-conoscenza-parte-a.md#index-8b9cfb3d76) — indice dei concetti (index.md duplicato maiuscolo, vedi Storico).
- [wiki/concepts/xotbase-resource-zen-pattern.md](wiki/reference/raccolta-architettura.md#xotbase-resource-zen-pattern-a36b3b0bb7), [wiki/concepts/queueable-action-execute-entrypoint.md](wiki/reference/raccolta-architettura.md#queueable-action-execute-entrypoint-fdf71edc8e), [wiki/concepts/queueable-action-trait-mandatory.md](wiki/reference/raccolta-architettura.md#queueable-action-trait-mandatory-bd87d37d25) — pattern architetturali chiave.
- [wiki/concepts/activity-domain-focus.md](wiki/reference/raccolta-conoscenza-parte-a.md#activity-domain-focus-38490dd38b), [wiki/concepts/activity-migration-ownership.md](wiki/reference/raccolta-architettura.md#activity-migration-ownership-94aad52f3b), [wiki/concepts/activity-log-attribute-changes-column.md](wiki/reference/raccolta-conoscenza-parte-a.md#activity-log-attribute-changes-column-b19101b025), [wiki/concepts/activity-log-single-migration-contract.md](wiki/concepts/activity-log-single-migration-contract.md) — regole di dominio specifiche Activity.
- [wiki/concepts/spatie-activitylog-module-dependency.md](wiki/reference/raccolta-conoscenza-parte-a.md#spatie-activitylog-module-dependency-6e54d161d1), [wiki/concepts/package-ownership-event-sourcing.md](wiki/reference/raccolta-conoscenza-parte-a.md#package-ownership-event-sourcing-8f84fbe92c) — ownership pacchetti.
- [wiki/concepts/testcase-hierarchy-architecture.md](wiki/reference/raccolta-verifiche-parte-b.md#testcase-hierarchy-architecture-12ac0a4277), [wiki/memories/testcase-hierarchy-decision.md](wiki/reference/raccolta-verifiche-parte-b.md#testcase-hierarchy-decision-e9551a9b04) — decisione architetturale TestCase (variante datata `-2026-06-10` identica in Storico).
- [wiki/concepts/no-app-support-queueable-actions.md](wiki/reference/raccolta-architettura.md#no-app-support-queueable-actions-1051fd06fd), [wiki/concepts/no-services-no-support-queueable-actions.md](wiki/reference/raccolta-architettura.md#no-services-no-support-queueable-actions-5a3c50107f) — divieto `Services`/`Support`, solo Actions.
- [wiki/concepts/schemas-tables-pattern.md](wiki/reference/raccolta-architettura.md#schemas-tables-pattern-dd855b94fe), [wiki/concepts/model-migration-seeder-rule.md](wiki/reference/raccolta-architettura.md#model-migration-seeder-rule-d3e2ee0c7c) — regola 1 modello = 1 migration + 1 seeder.
- [wiki/concepts/second-brain-local-discipline.md](wiki/reference/raccolta-conoscenza-parte-a.md#second-brain-local-discipline-3dfc91984d), [wiki/concepts/context-mode-activity-discipline.md](wiki/reference/raccolta-conoscenza-parte-a.md#context-mode-activity-discipline-ab5879fd9a), [wiki/concepts/context-overflow-prevention.md](wiki/reference/raccolta-conoscenza-parte-a.md#context-overflow-prevention-4338d12e44) — disciplina agente e contesto.
- [wiki/concepts/claude-audit-static.md](wiki/concepts/claude-audit-static.md), [wiki/concepts/ponytail-audit.md](wiki/reference/raccolta-verifiche-parte-b.md#ponytail-audit-d481ec70c6) — audit statici.
- [wiki/concepts/composer-root-minimal-nwidart.md](wiki/reference/raccolta-conoscenza-parte-a.md#composer-root-minimal-nwidart-c5951a656e), [wiki/concepts/organizzativa-money.md](wiki/reference/raccolta-conoscenza-parte-a.md#organizzativa-money-a937a371c7), [wiki/concepts/jpgraph-guide.md](wiki/reference/raccolta-conoscenza-parte-a.md#jpgraph-guide-40fec0fb77) (variante di `jpgraph-guide.md` in root), [wiki/concepts/duplicate-method-bodies.md](wiki/reference/raccolta-conoscenza-parte-a.md#duplicate-method-bodies-c883e659c6), [wiki/concepts/method-name-homonyms.md](wiki/reference/raccolta-conoscenza-parte-a.md#method-name-homonyms-baee367848), [wiki/concepts/phpstan-compliance.md](wiki/concepts/phpstan-compliance.md), [wiki/concepts/phpstan-module-config-zero.md](wiki/concepts/phpstan-module-config-zero.md), [wiki/concepts/phpstan-pest-discipline.md](wiki/concepts/phpstan-pest-discipline.md), [wiki/concepts/pest-bootstrap-extend-ignore.md](wiki/reference/raccolta-verifiche-parte-b.md#pest-bootstrap-extend-ignore-7242c43c76), [wiki/concepts/testing.md](wiki/argomenti/test.md#testing-4cb1e93da5) — vari concetti puntuali.
- [wiki/rules/index.md](wiki/reference/raccolta-conoscenza-parte-a.md#index-fb08723a83) (index.md duplicato, Storico), [wiki/rules/best-practices.md](wiki/reference/raccolta-conoscenza-parte-a.md#best-practices-1df6d44747), [wiki/rules/queueable-action-execute-entrypoint.md](wiki/reference/raccolta-architettura.md#queueable-action-execute-entrypoint-f4f685020c).
- [wiki/skills/index.md](wiki/skills/index.md), [wiki/commands/index.md](wiki/commands/index.md), [wiki/memories/index.md](wiki/reference/raccolta-conoscenza-parte-a.md#index-ea9abe25cb) — indici delle rispettive sotto-sezioni (ognuno con gemello index.md maiuscolo, vedi Storico).
- [wiki/sources/activity-core-sources.md](wiki/reference/raccolta-conoscenza-parte-a.md#activity-core-sources-15768b03ff) — fonti primarie del modulo.
- [wiki/how-to/gitmodules-sync-session.md](wiki/reference/raccolta-conoscenza-parte-a.md#gitmodules-sync-session-b904326997), [wiki/troubleshooting/git-merge-conflict-inventory.md](wiki/reference/raccolta-strumenti.md#git-merge-conflict-inventory-537ef5e8b0), [wiki/troubleshooting/git-push-dual-remote.md](wiki/reference/raccolta-strumenti.md#git-push-dual-remote-e68cf03e81), [wiki/integrations/integration.md](wiki/reference/raccolta-conoscenza-parte-a.md#integration-bd31f05167), [wiki/integrations/laravel-13-upgrade.md](wiki/reference/raccolta-conoscenza-parte-a.md#laravel-13-upgrade-09aec60b79).
- [wiki/schema.md](wiki/schema.md), [wiki/log.md](wiki/log.md), [wiki/AGENTS.md](wiki/reference/raccolta-strumenti.md#agents-34947056f5), [wiki/bmad-method.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#bmad-method-58f06866a8) (stub puntatore), [wiki/project-roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#project-roadmap-505821519e).
- [wiki/product/_da-riconciliare/product-strategy.md](wiki/reference/raccolta-conoscenza-parte-a.md#product-strategy-285d152f93) — gia' esplicitamente marcato "da riconciliare" dal path stesso.
- [wiki/_templates/concept.md](wiki/_templates/concept.md), [wiki/_templates/entity.md](wiki/_templates/entity.md), [wiki/_templates/source.md](wiki/_templates/source.md) — template per nuove pagine wiki, non contenuto.

`llm-wiki/` e' uno scaffold parallelo, in gran parte vuoto: [llm-wiki/index.md](wiki/reference/raccolta-conoscenza-parte-a.md#index-f8a87b09f0)
dichiara esplicitamente "no concept/entity/source pages created yet". Contenuto reale
solo in [llm-wiki/AGENTS.md](wiki/reference/raccolta-strumenti.md#agents-06e19313a1) e [llm-wiki/log.md](wiki/reference/raccolta-conoscenza-parte-a.md#log-83653df804)
(`llm-wiki/AGENTS.md` duplicato maiuscolo, vedi Storico). I template
`llm-wiki/_templates/*.md` sono stub identici a quelli di `wiki/_templates/`.

## Governance, regole del modulo e igiene della documentazione

- [rules-index.md](wiki/reference/raccolta-funzionalita-parte-a.md#rules-index-f0aca9f681) — indice regole.
- [docs-health.md](wiki/reference/raccolta-funzionalita.md#docs-health-886fe905e7) — stato di salute della documentazione (gia' segnalava 190 file "top-level" prima di questo audit; ora sono 755).
- `docs-archive-policy.md`: file rimosso nel commit `a871d44e` del 2026-10-08 (verificato 2026-10-14); non esiste piu' in `docs/`.
- [module-root-hygiene.md](module-root-hygiene.md), [root-file-policy.md](root-file-policy.md), [root-files-hygiene.md](root-files-hygiene.md) — igiene della root del modulo (tre documenti distinti ma tematicamente sovrapposti).
- [no-ai-tool-scaffold-dirs.md](wiki/reference/raccolta-strumenti.md#no-ai-tool-scaffold-dirs-00691c6c10) — perche' certe cartelle scaffold da tool AI non devono esistere qui.
- [no-git-lfs.md](wiki/reference/raccolta-strumenti.md#no-git-lfs-d89610fbd1) — Git LFS non si usa in questo progetto.
- [case-variant-collisions.md](wiki/reference/raccolta-funzionalita.md#case-variant-collisions-c048a665e8) — collisioni di nome per sola differenza di maiuscole (nel codice sorgente; vedi anche la sezione Storico di questo stesso indice per il fenomeno equivalente nei `.md`).
- [second-brain.md](wiki/reference/raccolta-funzionalita-parte-a.md#second-brain-b687e71ed3) — nota sul second brain di modulo.
- [agent-confidence-discipline.md](wiki/reference/raccolta-strumenti.md#agent-confidence-discipline-48e1c9807b), [agent-confidence-protocol.md](wiki/reference/raccolta-strumenti.md#agent-confidence-protocol-90e3946804), [confidence-guidelines.md](wiki/reference/raccolta-conoscenza-parte-a.md#confidence-guidelines-610b14ddfd) — tre documenti quasi gemelli sulla disciplina di confidenza dell'agente (contenuto simile ma non identico, candidati a fusione futura).
- [agent-edit-discipline.md](wiki/reference/raccolta-strumenti.md#agent-edit-discipline-b255247561) — puntatore a disciplina edit/qualita'.
- [architecture-rules.md](wiki/reference/raccolta-architettura.md#architecture-rules-0166b43811) — puntatore regole architetturali.
- [dependencies.md](wiki/reference/raccolta-funzionalita.md#dependencies-1bdc56ae5b), [dependency-intelligence.md](wiki/reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f) — dipendenze del modulo.
- [gestionale-platform-activity-audit.md](wiki/reference/raccolta-verifiche-parte-a.md#gestionale-platform-activity-audit-ccacc020bd), [gestionale-platform-audit-mapping.md](wiki/reference/raccolta-verifiche-parte-a.md#gestionale-platform-audit-mapping-e9aa747630) — mappatura Activity vs Platform.AuditLog.

## Traduzioni

- [translations.md](wiki/reference/raccolta-funzionalita-parte-a.md#translations-103e91a802) — traduzioni del modulo.
- [lang-link.md](wiki/reference/raccolta-funzionalita.md#lang-link-321cd99265) — collegamento alle traduzioni (versione piu' estesa 121 righe; varianti in Storico).

## Sicurezza

- [SECURITY.md](wiki/reference/raccolta-sicurezza.md#security-013c61324b) — documentazione di sicurezza (SECURITY.md duplicato maiuscolo, vedi Storico).

## Ambiente, tooling, MCP e QMD

- [env-development-configuration.md](wiki/reference/raccolta-strumenti.md#env-development-configuration-793dce3545) — configurazione ambiente di sviluppo.
- [mcp-configuration.md](wiki/reference/raccolta-strumenti.md#mcp-configuration-c715fd125d) — configurazione server MCP.
- [mcp-server-recommended.md](wiki/reference/raccolta-strumenti.md#mcp-server-recommended-f8a928a871) — MCP consigliati per il modulo (MCP-SERVER-RECOMMENDED.md duplicato maiuscolo; `mcp_server_recommended.md`/`mcp-server-recommended.md` sono invece stub puntatori a Themes, vedi Storico — attenzione: 4 file quasi omonimi con due ruoli diversi).
- [qmd-setup.md](wiki/reference/raccolta-strumenti.md#qmd-setup-aae4857211) — setup QMD per il modulo (qmd-setup.md duplicato maiuscolo, vedi Storico).
- [boost-skill-fix-summary.md](wiki/reference/raccolta-diagnostica.md#boost-skill-fix-summary-7b3ff449f5) — fix skill Boost (`boost_skill_fix_summary.md` e' invece uno stub puntatore Themes, vedi Storico).
- [laravel-13-upgrade.md](wiki/reference/raccolta-funzionalita.md#laravel-13-upgrade-9bdb8658fb) — upgrade Laravel 13 (contenuto simile a `wiki/integrations/laravel-13-upgrade.md`, non identico).

## Git, conflitti e sync multi-organizzazione

- [git-conflicts-resolution-summary.md](wiki/reference/raccolta-strumenti.md#git-conflicts-resolution-summary-9fda2151cf) — risoluzione conflitti Git (`git-conflicts-resolution-sumy.md` e' uno stub puntatore Themes con refuso nel nome, vedi Storico).
- [conflict-resolution.md](wiki/reference/raccolta-diagnostica.md#conflict-resolution-a4141ba3a2) — nota generale di conflict resolution.
- [merge-conflicts-list.md](wiki/reference/raccolta-funzionalita.md#merge-conflicts-list-f2fe391da4) — elenco file con marker di conflitto (`merge-conflict-files-list.md` e' uno stub puntatore Themes, nome quasi omonimo, vedi Storico).
- [git-multi-org-sync-handoff.md](wiki/reference/raccolta-strumenti.md#git-multi-org-sync-handoff-caa8b356a5) — handoff sync multi-org (STORY-003).
- [multi-org-sync-laraxot-provtv.md](wiki/reference/raccolta-funzionalita.md#multi-org-sync-laraxot-provtv-95a6ff3265) — sincronizzazione laraxot + provtv.
- [wiki/how-to/gitmodules-sync-session.md](wiki/reference/raccolta-conoscenza-parte-a.md#gitmodules-sync-session-b904326997) — sessione di sync `.gitmodules`.
- [wiki/troubleshooting/git-merge-conflict-inventory.md](wiki/reference/raccolta-strumenti.md#git-merge-conflict-inventory-537ef5e8b0) — inventario conflitti (variante datata `-2026-04-28` identica in Storico).
- [wiki/troubleshooting/git-push-dual-remote.md](wiki/reference/raccolta-strumenti.md#git-push-dual-remote-e68cf03e81) — push su doppio remote.

## Prompt operativi

- [prompts/fix.md](wiki/reference/raccolta-strumenti.md#fix-c7c111792a), [prompts/fix01.md](wiki/reference/raccolta-strumenti.md#fix01-3e19755bd8), [prompts/fix02.md](wiki/reference/raccolta-strumenti.md#fix02-4523ca5534), [prompts/fix03.md](wiki/reference/raccolta-strumenti.md#fix03-bc3021bfba) — prompt di fix su connessione DB `activity`.
- [prompts/test01.md](wiki/reference/raccolta-verifiche-parte-b.md#test01-5eb92c738f) — prompt di test.

## Analisi storiche di dominio / modelli

- [modelli-factory-seeder-analisi.md](wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-b248e73702) — analisi modelli/factory/seeder multi-modulo (versione piu' estesa 373 righe; varianti in Storico).
- [models-analysis.md](wiki/reference/raccolta-architettura.md#models-analysis-fc6afa5bd5), [models-factory-seeder-analysis.md](wiki/reference/raccolta-architettura.md#models-factory-seeder-analysis-54cbe33bc4) — analisi equivalenti in inglese, scope solo Activity.
- [folio-volt-best-practices.md](wiki/reference/raccolta-conoscenza-parte-a.md#folio-volt-best-practices-c484da2994) — best practice Folio + Volt.
- [frameworks.md](wiki/reference/raccolta-funzionalita.md#frameworks-9f77f3c979) — note di integrazione framework (FRAMEWORKS.md duplicato maiuscolo, vedi Storico).
- [project-structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#project-structure-a57cabbf6c) — struttura di progetto (project-structure.md duplicato, vedi Storico).
- [quick-start.md](wiki/reference/raccolta-funzionalita.md#quick-start-b9473c6adc) — quick start (quick-start.md duplicato, vedi Storico).
- [on-demand-pattern.md](wiki/reference/raccolta-architettura.md#on-demand-pattern-1df90351a0) — pattern on-demand del modulo (on-demand-pattern.md duplicato, vedi Storico).
- [performance-optimization.md](wiki/reference/raccolta-interfaccia.md#performance-optimization-8c37e64ed5) — performance optimization (performance-optimization.md duplicato, vedi Storico).
- [performance/activity-log-optimization.md](wiki/reference/raccolta-interfaccia.md#activity-log-optimization-e123532053) — ottimizzazione log attivita' (versione piu' estesa 567 righe; 3 varianti + 3 copie in `performance/archive/` in Storico).
- [pandoc_guide.md](wiki/argomenti/documentazione-e-agenti.md#pandoc-guide-2d59870709) — generazione documentazione con Pandoc (PANDOC_GUIDE.md duplicato maiuscolo, vedi Storico).
- [tecnico/laraxot/module-activity.md](wiki/reference/raccolta-funzionalita-parte-a.md#module-activity-e1121f749a) — overview tecnica modulo (contiene anche un puntatore Themes in testa; `tecnico/laraxot/archive/module-activity.md` e' una versione archiviata piu' corta, vedi Storico).
- [CHANGELOG.md](CHANGELOG.md) — changelog del modulo.

## Storico / da consolidare

Questa sezione raccoglie i cluster di file quasi identici individuati con un confronto
automatico (nome normalizzato + conteggio righe) piu' alcuni duplicati trovati a mano.
**Nessuno di questi file e' stato toccato.** Per ciascun cluster e' indicato quale
variante e' collegata come riferimento primario nelle sezioni sopra.

### Varianti di sola maiuscola/minuscola o underscore/trattino (stesso contenuto)

`api.md`/`API.md` · `architecture.md`/`architecture.md` · `bad_practices.md`/`bad_practices.md` ·
`best_practices.md`/`best_practices.md` · `business_logic_analysis.md`/`business_logic_analysis.md` ·
`code_quality_analysis.md`/`CODE_QUALITY_ANALYSIS.md` · `consolidation-analysis.md`/`CONSOLIDATION_ANALYSIS.md` ·
`critical-migration-constraints.md`/`CRITICAL_MIGRATION_CONSTRAINTS.md` · `database-schema.md`/`database-schema.md` ·
`frameworks.md`/`FRAMEWORKS.md` · `index.md`/`index.md` · `migrations.md`/`MIGRATIONS.md` ·
`metodi_duplicati_analisi.md`/`metodi_duplicati_analisi.md` · `on-demand-pattern.md`/`on-demand-pattern.md` ·
`pandoc_guide.md`/`PANDOC_GUIDE.md` · `patterns.md`/`PATTERNS.md` · `performance-optimization.md`/`performance-optimization.md` ·
`phpmd-analysis.md`/`PHPMD-ANALYSIS.md` (+ stub `phpmd_analysis.md`/`PHPMD_ANALYSIS.md`) ·
`product_launch_plan.md`/`product_launch_plan.md` · `product_roadmap.md`/`product_roadmap.md` ·
`product_strategy.md`/`product_strategy.md` · `project-structure.md`/`project-structure.md` ·
`qmd-setup.md`/`qmd-setup.md` · `quality_report.md`/`QUALITY_REPORT.md` ·
`query_optimization_analysis.md`/`QUERY_OPTIMIZATION_ANALYSIS.md` (+ stub quasi vuoto `query-optimization-analysis.md`) ·
`quick-start.md`/`quick-start.md` · `SECURITY.md`/`SECURITY.md` · `sprint_planning.md`/`sprint_planning.md` ·
`tech-spec.md`/`TECH_SPEC.md` · `user_research.md`/`user_research.md` · `readme-update.md`/`readme_update.md` ·
`redundancy_analysis.md`/`redundancy_analysis.md` (entrambi stub vuoti) ·
`filament/filament-v4-icon-size-fix.md` (+ `filament-v4-icon-size-fix-attribute.md`, ex `-2.md`, `FILAMENT_V4_ICON_SIZE_FIX.md`, `filament_v4_icon_size_fix.md`) ·
`filament/filament-v4-upgrade.md` (+ `filament-v4-upgrade-documentation.md`, ex `-2.md`, `FILAMENT_V4_UPGRADE.md`, `filament_v4_upgrade.md`) ·
`filament/archive/filament-v4-icon-size-fix.md` (+ maiuscolo/underscore) ·
`filament/archive/filament-v4-upgrade.md` (+ maiuscolo/underscore) ·
`guides/event-sourcing.md`/`guides/event_sourcing.md` (stub) ·
`guides/archive/event-sourcing.md`/`guides/archive/event_sourcing.md` ·
`llm-wiki/agents.md`/`llm-wiki/AGENTS.md` ·
`performance/activity-log-optimization.md` (+ `activity-log-optimization-module.md`, ex `-2.md`, `ACTIVITY_LOG_OPTIMIZATION.md`, `activity_log_optimization.md`) ·
`performance/archive/activity-log-optimization.md` (+ maiuscolo/underscore/`-renamed.md`) ·
`roadmap/00-index.md`/`roadmap/00-index.md` · `wiki/AGENTS.md`/`wiki/AGENTS.md` ·
`wiki/PROJECT-ROADMAP.md`/`wiki/project-roadmap.md` · `wiki/schema.md`/`wiki/schema.md` ·
`wiki/commands/index.md`/`wiki/commands/index.md` · `wiki/concepts/index.md`/`wiki/concepts/index.md` ·
`wiki/memories/index.md`/`wiki/memories/index.md` · `wiki/rules/index.md`/`wiki/rules/index.md` ·
`wiki/skills/index.md`/`wiki/skills/index.md` · `tecnico/laraxot/archive/module-activity.md`/`module_activity.md` ·
`use_cases/shop/archive/console-commands.md`/`console_commands.md` (entrambi stub vuoti) ·
`00-index.md`/`00-index.md` (+ `00-index-documentation.md` quasi vuoto).

**Nota**: `bad-practices.md`, `best-practices.md`, `code-quality.md`, `mcp_server_recommended.md`/`mcp-server-recommended.md`,
`boost_skill_fix_summary.md`, `phpmd_analysis.md`/`PHPMD_ANALYSIS.md` non sono duplicati del contenuto reale:
sono stub con frontmatter `canonical:` che puntano a `Themes/docs/shared-components/...` (vedi sezione dedicata
sotto). Coesistono per coincidenza di nome con le varianti che invece hanno contenuto reale — non vanno confusi.

### Numerazioni progressive (`-1`, `-2`, `-duplicate`, `-latest`) con contenuto quasi identico

`advanced-event-sourcing-patterns.md` (+ `-1.md`, `-duplicate.md`, `advanced_event_sourcing_patterns.md`, e imparentato `advanced-event-sourcings.md`) ·
`business-logic-analysis.md` (+ `-1.md`) · `dry-kiss-analysis.md` (+ `-latest.md`, `-.md`) ·
`errori-migrazione-activity-table-lezioni.md` (+ `-1.md`, `errori_migrazione_activity_table_lezioni.md`) ·
`filament-errors.md` (+ `-duplicate.md`, `filament_errors.md`) ·
`filament-resource-guidelines.md` (+ `-1.md`, maiuscolo, underscore) ·
`lang-link.md` (+ `-1.md`, `-duplicate.md`, `lang_link.md`) ·
`login-test-implementation-summary.md` (+ `-1.md`, underscore) ·
`login-test-implementation-sumy.md` (+ `-1.md`, refuso di "summary") ·
`metodi-duplicati-analisi.md` (+ maiuscolo/underscore) · `modelli-factory-seeder-analisi.md` (+ `-1.md`, underscore) ·
`phpstan-analysis-november.md`/`phpstan-analysis-november-2025.md` · `phpstan-fixes.md` (+ `-1.md`, stub underscore) ·
`phpstan-fixes-activity.md` (+ `-1.md`, underscore) · `quality-status.md` (+ `-.md`, `-2025-11.md`; `-nov.md` e' stub) ·
`event-sourcing-examples-duplicate.md`/`event_sourcing_examples.md` (+ stub `event-sourcing-examples.md`) ·
`event-sourcing-introduction-duplicate.md`/`event_sourcing_introduction.md` (+ stub `event-sourcing-introduction.md`) ·
`test-archive-1.md`/`test-archive-2.md` (entrambi vuoti).

### Collisione di naming con contenuto diverso (attenzione, non fondere alla cieca)

- `module-analysis.md` (87 righe, "Comprehensive Analysis") vs `module_analysis.md` (319 righe, "Modulo Activity - Logging e Event Sourcing"): nomi quasi identici, contenuto diverso. `module_analysis.md` e' invece un quasi-duplicato di `module.md` (320 righe, stesso titolo).
- `structure.md` (root, 414 righe) vs `architecture/structure.md` (413 righe): stesso titolo "Modulo Activity", da verificare a mano se sono la stessa cosa copiata in due posti o se sono divergenti.
- `testing-structure-login-analysis.md` (root, 186 righe) vs `architecture/testing-structure-login-analysis.md` (174 righe): stesso titolo "Struttura Corretta dei Test di Login - Analisi Completa".
- `mcp-server-recommended.md`/`MCP-SERVER-RECOMMENDED.md` (contenuto reale, 23 righe) vs `mcp_server_recommended.md`/`mcp-server-recommended.md` (stub puntatore Themes, 7 righe): quattro file quasi omonimi, due ruoli diversi.
- `bad-practices.md`/`best-practices.md` (trattino, stub puntatore Themes) vs `bad_practices.md`/`best_practices.md` (underscore, contenuto reale locale): stesso schema del punto precedente.
- `git-conflicts-resolution-summary.md` (contenuto reale) vs `git-conflicts-resolution-sumy.md` (stub puntatore Themes, refuso "sumy" per "summary").
- `merge-conflicts-list.md` (contenuto reale) vs `merge-conflict-files-list.md` (stub puntatore Themes, nome simile ma non identico).

### Duplicazione sistemica: serie numerata + alias senza numero

Interessa `docs/roadmap/` e i tre alberi `docs/use_cases/{bank,prediction_market,shop}/`:
ogni sezione ha sia un file numerato (`01-introduzione.md`, `02-architettura.md`, ...) sia
un alias omonimo senza numero (`introduzione.md`, `architettura.md`, ...) con contenuto
quasi identico. La serie numerata e' quella collegata come riferimento di lettura nelle
sezioni sopra; gli alias non sono cancellati. Esempio verificabile:

```bash
find Modules/Activity/docs/use_cases Modules/Activity/docs/roadmap -regextype posix-extended \
  -regex '.*/[0-9]{2}-[a-z-]+\.md'
```

### Configuration
The module can be configured through the `config/activity.php` file:
- Log retention policies
- Activity types to track
- Database connection settings

63 file sotto `docs/` sono stub minimi (6-7 righe) con frontmatter `module: theme` +
`canonical: ../../../Themes/docs/shared-components/...` (pattern architetturale
intenzionale di "on-demand", non un incidente di duplicazione): `ai-methodologies.md`,
`aws_test_vs_database_connection.md`, `bad-practices.md`, `best-practices.md`,
`boost_skill_fix_summary.md`, `business-logic.md`, `code-quality.md`, `codex-error-fix.md`,
`event-sourcing-examples.md`, `event-sourcing-introduction.md`, `event-sourcing.md`,
`filament/filament-v4-upgrade.md`, `filaments.md`, `file-naming-rules.md`,
`git-conflicts-resolution-sumy.md`, `guides/event-sourcing.md`, `guides/event_sourcing.md`,
`jpgraph.md`, `logging_optimization.md`, `login-test-implementation.md`,
`mcp_server_recommended.md`, `mcp-server-recommended.md`, `merge-conflict-files-list.md`,
`metodiuplicati-analisi.md`, `migration-filament.md`, `migration-filament.md`,
`migrazione-filament.md`, `migrazione-filament.md`, `outputs/README.md`,
`performance/archive/activity_log_optimization-renamed.md`, `phpinsightss.md`,
`phpmd.md`, `phpmd.md`, `phpmd_analysis.md`, `PHPMD_ANALYSIS.md`, `phpmds.md`,
`phpstan.md`, `phpstan_fixes.md`, `quality-status-nov.md`, `query-optimization.md`,
`query-optimization-analysis.md`, `raw/README.md`, `redundancy_analysis.md`,
`redundancy_analysis.md`, `simplechartwidget-quality-analysis.md`,
`tecnico/laraxot/module_activity.md`, `wiki/bmad-method.md`, e le varianti "best-practice"/
"analysis"/"flusso-utente"/"console-commands" dentro `use_cases/bank/`,
`use_cases/prediction_market/` e `use_cases/shop/` (incluso `use_cases/shop/archive/`).
Non richiedono consolidamento: sono puntatori voluti, non copie accidentali.

## Related Modules
- [User Module](../User/docs/README.md) - User authentication and management
- [Notify Module](../Notify/docs/index.md) - Notification system
- [Xot Module](../Xot/docs/index.md) - Core base classes
- [User Module](../user/docs/readme.md) - User authentication and management
- [Notify Module](../notify/docs/index.md) - Notification system
- [Xot Module](../xot/docs/index.md) - Core base classes

## Related Modules

## Related Modules
- [User Module](../User/docs/README.md) - User authentication and management
- [Notify Module](../Notify/docs/index.md) - Notification system
- [Xot Module](../Xot/docs/index.md) - Core base classes
- [User Module](../user/docs/README.md) - User authentication and management
- [Notify Module](../notify/docs/index.md) - Notification system
- [Xot Module](../xot/docs/index.md) - Core base classes

Quattro copie parallele dello stesso lotto di file di test/placeholder, quasi tutte a
0-3 righe (`archived-note.md`, `documentation*.md`, `2024-03-27.md`, `test*.md`,

Quattro copie parallele dello stesso lotto di file di test/placeholder, quasi tutte a
0-3 righe (`archived-note.md`, `documentation*.md`, `test*.md`,
`import-placeholder*.md`, `filament*.md`, `changelog*.md`): presenti sia direttamente
in `docs/` (es. `test02.md`, `test-archive-1.md`, `archived-note.md`), sia in
`docs/root-md-files/`, `docs/root-txt-files/` e `docs/raw/root-import/`. Non collegati
individualmente in questo indice perche' privi di contenuto informativo; elencabili con:

```bash
find Modules/Activity/docs/root-md-files Modules/Activity/docs/root-txt-files \
  Modules/Activity/docs/raw/root-import -name '*.md'
```

Questi 4 gruppi restano come testimonianza storica di un import automatico mal riuscito
(vedi anche `docs/no-ai-tool-scaffold-dirs.md` per la policy su cartelle-scaffold).

### File placeholder vuoti (solo titolo H1, zero contenuto)

`domain-logic.md`, `data-models.md`, `validation.md`, `integration.md`, `workflows.md`,
cartelle di import grezzo sopra citate (49 file a 0 righe in tutto il modulo).

## Numeri di questo audit

- File `.md` totali sotto `docs/`: 755.
- Cluster di duplicati quasi identici individuati (nome normalizzato + confronto righe): 92, per 227 file coinvolti.
- File completamente vuoti (0 righe): 49.
- File stub con puntatore `canonical:` verso `Themes/docs/shared-components/`: 73 (di cui 6 template `_templates/`, 4 ibridi con contenuto reale aggiuntivo, 63 stub puri).
- File indicizzati esplicitamente per argomento in questo documento: la quasi totalita' dei restanti file con contenuto reale; le eccezioni (import grezzo/placeholder vuoti) sono referenziate per gruppo con comando `find` riproducibile, non singolarmente.
## Naming dei file (nessuna data nel nome)

Audit qualita' #64: tutti i `.md` con data/timestamp nel nome sono stati rinominati
(la data e' ora nel frontmatter `created:`) oppure uniti al file canonico omonimo;
i placeholder vuoti datati di `raw/root-import/` sono stati rimossi.
Dettagli: [stories/0011-audit-qualita.story.md](wiki/argomenti/storie-aperte.md#0011-audit-qualita-74892475f8). Verifica:

```bash
python3 -I bashscripts/tools/docs/md-filenames.py check --paths laravel/Modules/Activity/docs
```

Esempi ancora presenti: `documentation-2024-03-27.md`, `quality-status-2025-11.md`,
`stories/0007-phpstan-cleanup-activity.story.md`,
`bmad/stories/*-20260928*.story.md`, `wiki/troubleshooting/git-merge-conflict-inventory-april.md`,
`raw/root-import/*2024*`. Procedura: [docs-clean.md](../../../../bashscripts/docs/prompts/docs-clean.md).

## Troubleshooting

- Performance log grandi, entry mancanti, config: vedi wiki troubleshooting del modulo.
- File vuoti/import grezzo: referenziati per gruppo sopra, non cancellare a tappeto.

## Mappa delle cartelle

Elenco generato dall'audit qualita' (issue #64): ogni cartella di `docs/` con il numero di file `.md`.
Le cartelle di import grezzo (`raw/`, `root-*-files/`), immagini e log sono escluse.

| Cartella | File .md |
|---|---|
| [`actions/`](wiki/reference/raccolta-architettura.md) | 1 |
| [`architecture/`](wiki/reference/raccolta-architettura.md) | 3 |
| [`archive/`](archive/) | 34 |
| [`bmad/`](bmad/index.md) | 56 |
| [`charts/`](wiki/reference/raccolta-interfaccia.md#readme-eb42cbabeb) | 1 |
| [`concepts/`](wiki/reference/raccolta-interfaccia.md) | 1 |
| [`database/`](wiki/reference/raccolta-architettura.md) | 1 |
| [`development/`](wiki/reference/raccolta-storie-e-requisiti.md) | 1 |
| [`ecc/`](wiki/argomenti/documentazione-e-agenti.md) | 2 |
| [`epics/`](wiki/reference/raccolta-storie-e-requisiti.md) | 1 |
| [`errori/`](wiki/reference/raccolta-diagnostica.md) | 7 |
| [`filament/`](wiki/reference/raccolta-interfaccia.md) | 10 |
| [`guides/`](wiki/reference/raccolta-conoscenza-parte-a.md) | 4 |
| [`investigation/`](wiki/reference/raccolta-funzionalita.md) | 2 |
| [`llm-wiki/`](wiki/reference/raccolta-conoscenza-parte-a.md#index-f8a87b09f0) | 6 |
| [`performance/`](wiki/reference/raccolta-interfaccia.md) | 4 |
| [`prompts/`](wiki/reference/raccolta-strumenti.md) | 6 |
| [`quality-analysis/`](wiki/reference/raccolta-verifiche-parte-b.md) | 1 |
| [`roadmap/`](wiki/argomenti/prodotto-e-roadmap.md#index-b9770007b1) | 32 |
| [`stories/`](stories/) | 9 |
| [`tasks/`](tasks/) | 36 |
| [`tecnico/`](wiki/reference/raccolta-funzionalita-parte-a.md) | 4 |
| [`testing/`](wiki/reference/raccolta-verifiche-parte-b.md) | 4 |
| [`troubleshooting/`](wiki/reference/raccolta-diagnostica.md) | 1 |
| [`ui-ux/`](wiki/reference/raccolta-funzionalita-parte-a.md) | 1 |
| [`use-cases/`](wiki/reference/raccolta-funzionalita-parte-a.md) | 1 |
| [`use_cases/`](wiki/reference/raccolta-funzionalita-parte-a.md) | 116 |
| [`wiki/`](wiki/index.md) | 105 |
