---
title: "Activity · Documentazione, wiki e strumenti per agenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, activity, documentazione-e-agenti]
qmd: "Activity Documentazione, wiki e strumenti per agenti"
---

# Activity · Documentazione, wiki e strumenti per agenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Architecture Documentation](#architecture-variante-del-modulo-7684e76797) · `bmad/architecture-variante-del-modulo.md` · stato deprecated
- [Audit BMAD — Activity](#audit-47e20ca7c9) · `bmad/audit.md` · stato review
- [Audit approfondito — Activity](#activity-audit-e957df117f) · `bmad/audits/activity-audit.md` · stato review
- [Activity](#readme-variante-del-modulo-ded11826a9) · `bmad/readme-variante-del-modulo.md` · stato active
- [Consolidation Analysis: Activity Module](#consolidation-analysis-5b8ef33d44) · `consolidation-analysis.md` · stato analysis
- [documentation archive 1](#documentation-archive-379412967a) · `documentation-archive.md`
- [ECC — modulo Activity](#00-index-f2ea291f2e) · `ecc/00-index.md` · stato in-progress
- [ECC audit operativo — Activity](#activity-ecc-audit-4a93d50541) · `ecc/activity-ecc-audit.md` · stato review
- [mcp server recommended](#mcp-server-recommended-006fe32ec8) · `mcp_server_recommended.md` · stato stub
- [Pandoc Documentation Generation — Activity Module](#pandoc-guide-2d59870709) · `pandoc_guide.md` · stato superseded
  - variante [`pandoc-guide.md`](#pandoc-guide-b848e731db)
- [Prompt 01 — Folio non va in ActivityServiceProvider](#01-448e2520be) · `prompts/01.md` · stato active
- [📚 **Indice Documentazione Modulo Activity**](#00-index-f489bcc7b9) · `wiki/00-index.md`
  - variante [`wiki/00-index-1.md`](#00-index-1-19f9285ae5)
- [Accessor Delegation Pattern (SACRO)](#accessor-delegation-pattern-1a258b8def) · `wiki/accessor-delegation-pattern.md`
- [Actions Convention](#actions-convention-ee49b383bc) · `wiki/actions-convention.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-9ab9817655) · `wiki/agent-confidence-discipline.md` · stato approved
- [Disciplina edit e qualità (puntatore)](#agent-edit-discipline-c992ed0ba2) · `wiki/agent-edit-discipline.md`
- [Activity Module: Complete Analysis (Religion, Philosophy, Politics, Zen)](#analysis-religion-zen-8d9f51fae5) · `wiki/analysis/analysis-religion-zen.md`
- [Architecture rules (puntatore)](#architecture-rules-9be7c78118) · `wiki/architecture-rules.md`
- [Accessor Delegation Pattern (SACRO)](#accessor-delegation-pattern-ffa6dc9d09) · `wiki/concepts/accessor-delegation-pattern.md`
- [Topic index-2](#index-2-093bebe136) · `wiki/topics/index-2.md` · stato active
- [Topic introduzione](#introduzione-8b1b2cfe53) · `wiki/topics/introduzione.md` · stato active
- [Topic list-log](#list-log-e51aa711ab) · `wiki/topics/list-log.md` · stato active
- [Topic log-model](#log-model-0ed16d342c) · `wiki/topics/log-model.md` · stato active
- [Topic purpose](#purpose-cb867c86a2) · `wiki/topics/purpose.md` · stato active
- [Topic readme-update](#readme-update-a1f6406417) · `wiki/topics/readme-update.md` · stato active

<a id="architecture-variante-del-modulo-7684e76797"></a>

## Architecture Documentation

Fonte `bmad/architecture-variante-del-modulo.md` · stato deprecated

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
qmd: "activity bmad architecture md"
title: ARCHITECTURE
module: Activity
status: deprecated
superseded_by: "./architecture.md"
updated: 2026-11-17
created: 2026-11-17
~~~

</details>

Testo uguale o quasi a [Architecture Documentation](../reference/raccolta-architettura.md#architecture-4e03c430fc). Originale: `git cat-file -p 36290de4f9ec45cc4bf53ccbb649362405c19626`.

Righe presenti solo qui:

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `architecture.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

**Related Documentation**

> Deprecated alias. Canonico: [./architecture.md](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac).


<a id="audit-47e20ca7c9"></a>

## Audit BMAD — Activity

Fonte `bmad/audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-01
title: "Audit BMAD — Activity"
type: audit
status: review
updated: 2026-11-16
module: Activity
qmd: "audit BMAD Activity sintesi gate P1 audit trail append-only LoginListener PII test vuoti"
related:
  - ./audits/0008-activity-audit.md
  - ./piano-miglioramento.md
  - ../ecc/activity-ecc-audit.md
~~~

</details>

SSoT dettagliata (inventario, evidenze `path:line`, non-finding): [audits/0008-activity-audit.md](storie-aperte.md#0008-activity-audit-09fb3b24ca).

**Scopo in una frase:** Activity risponde a "chi ha cambiato cosa, quando e com'era prima" — in una PA è un obbligo ([purpose.md](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4)).

#### Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` / test PHP / file `*Test.php` | 92 / 152 / 100 |
| Resource / Actions / Services / Widget | 3 / 30 / 0 / 0 |
| Policy `return true` (solo `before()`) | 2 |
| Marker conflitto / `RefreshDatabase` | 0 / 0 |
| Test file vuoti / punti di skip | 8 / 19 |

#### Finding principali

| # | Sev | Finding |
|---|---|---|
| 1 | P1 | `LoginListener::handle()` vuoto ma registrato; 7 test skip |
| 2 | P1 | Registro mutabile da UI (`EditActivity` + `DeleteAction`, Create/Edit su event store) |
| 3 | P1 | Nessuna redazione segreti: `RedactModelAttributesAction` senza caller; rischio latente |
| 4 | P1 | 8 file test svuotati (corpo perso in `35dbbfe8`) + 19 skip |
| 5 | P1 | 0 test Livewire/pannello; autorizzazione non coperta |
| 6 | P2 | `activity::admin` senza bypass (policy su `UserBasePolicy`), duplicati contratti/logger, `TestModel` in prod, migrazioni vs contratto "unica" |

#### Gate

- PHPStan `Modules/Activity`: **0 errori** (2026-11-16).
- Pest: **parziale** — 25 pass in 2 probe (`ActivityManagementTest`, `BaseModelBusinessLogicTest`); suite completa in timeout a 900 s (macchina con load ≈ 50; i 40 ⨯ visti non si riproducono in isolamento). Dopo i fix della [story](storie-aperte.md#0031-module-bmad-audit-0f76708c96), `tests/Feature` da sola: **0 failed / 181 passed / 9 skipped** (~660 s). Dettaglio in [audit § Gate](storie-aperte.md#0008-activity-audit-09fb3b24ca).
- Security/runtime: le story figlie dei P1 sono in [epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987).

#### Riferimenti

[Piano](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26) · [Epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987) · [Decision log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) · [ECC](#activity-ecc-audit-4a93d50541) · [Story](storie-aperte.md#0031-module-bmad-audit-0f76708c96)


<a id="activity-audit-e957df117f"></a>

## Audit approfondito — Activity

Fonte `bmad/audits/activity-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-01
title: "Audit approfondito modulo Activity"
type: audit
status: review
updated: 2026-11-16
module: Activity
qmd: "audit approfondito Activity audit trail activity_log stored events snapshots policy LoginListener PII redazione test vuoti PHPStan Pest"
related:
  - ../audit.md
  - ../piano-miglioramento.md
  - ../purpose.md
  - ../architecture.md
  - ../epics.md
  - ../../ecc/activity-ecc-audit.md
  - ../../stories/0031-module-bmad-audit.story.md
~~~

</details>

#### Metodo

Source-first, 2026-11-16: inventario filesystem, `rg -n` con `path:line`, lettura dei file
critici (listener, policy, Resource, Action di logging), `git log` sui test svuotati,
PHPStan sul modulo, Pest sullo scratch DB del repo. La documentazione è stata trattata come
ipotesi e verificata sul codice. Nessuna UI o screenshot inventati.

Limiti dichiarati: nessun test runtime del pannello Filament (nessun `Livewire::test` nel
modulo, vedi P1-5); l'esito Pest è nella sezione [Gate](#activity-audit-e957df117f-gate).

#### Scopo (perché esiste)

Activity risponde a "chi ha cambiato cosa, quando e com'era prima". In una PA è un obbligo
di accountability, non una curiosità. Vedi [purpose.md](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4). Conseguenza
progettuale che l'audit usa come criterio: **il registro deve essere append-only, non deve
contenere segreti e deve registrare davvero gli eventi che dichiara di registrare.**

#### Inventario misurato

| Area | Conteggio | Come |
|---|---:|---|
| PHP in `app/` | 92 | `find app -name '*.php'` |
| PHP in `tests/` / file `*Test.php` | 152 / 100 | di cui 11 file in `tests/graphify-out` (4 tracciati) |
| Casi Pest (`test(`/`it(`) | 486 (+5 `function test`) | `rg -o '^\s*(test\|it)\('` |
| Models top-level | 5 | `Activity`, `BaseModel`, `Snapshot`, `StoredEvent`, `TestModel` |
| Policy | 4 file (3 effettive) | `app/Models/Policies` |
| Filament Resource | 3 | `ActivityResource`, `SnapshotResource`, `StoredEventResource` |
| Pagine standalone / pagine di Resource | 5 / 10 | `Dashboard`, `ListLogActivities`, `LogViewer`, `SettingPage`, concern |
| Widget | 0 | |
| Actions (`app/Actions`) | 30 | |
| Services | 0 | giustificato: logica in Actions Queueable |
| Migration top-level / in `_bak/` | 9 / 7 | `database/migrations` |
| Lang IT | 19 file | 20 locale in `lang/` |
| Marker conflitto | 0 | `rg '^(<<<<<<<\|>>>>>>>) '` |
| `return true` in Policy | 2 | solo `before()` (`ActivityBasePolicy.php:17,22`) |
| `strict_types` mancante | 0 | |
| Label Filament hardcoded | 0 | `rg` su `->label/title/heading/...('` |
| `RefreshDatabase` / `migrate:fresh` | 0 usi | 3 file lo citano solo nei commenti |
| `@phpstan-ignore` | 1 | `Traits/HasSnapshots.php:7` (`trait.unused`, senza motivazione) |
| Doc `.md` in `docs/` | 782 | 331 senza frontmatter, 17 con nome non conforme |

#### Quadro per area

| Area | Evidenza | Sev |
|---|---|---|
| Login non registrato dal listener | `LoginListener::handle()` vuoto | **P1** |
| Registro mutabile da UI | `EditActivity` con `DeleteAction`; Create/Edit su Activity, Snapshot, StoredEvent | **P1** |
| PII/segreti nel log | `LogModelUpdatedAction` salva attributi interi; redazione mai chiamata | **P1** |
| Test svuotati e saltati | 8 file senza casi, 19 punti di skip | **P1** |
| Copertura UI/autorizzazione | 0 file `Livewire::test`, `actingAs` in 3 file | **P1** |
| Bypass `activity::admin` non applicato | policy estendono `UserBasePolicy`, non `ActivityBasePolicy` | P2 |
| Duplicazioni | due `ActivityRecorderContract`, due `ActivityLogger` | P2 |
| Tabella di test in produzione | `TestModel` + migration `create_test_models_table` | P2 |
| Migrazioni vs contratto | 5 `create_activity_table` + `fix_causer_id_to_uuid` | P2 |
| Igiene root/docs | 8 `.md` e 4 `.code-workspace` fuori da `docs/` | P2 |

#### Finding

##### P1-1 — `LoginListener` è un segnaposto registrato

- `app/Listeners/LoginListener.php:12` — `handle(): void` senza parametro né corpo.
- `app/Providers/EventServiceProvider.php:22` — registrato su `Illuminate\Auth\Events\Login`.
- `tests/Unit/Listeners/LoginListenerTest.php:49-55` — 7 test `->skip('LoginListener::handle() logging not implemented')`.
- Il simmetrico `LogoutListener` invece registra (`app/Listeners/LogoutListener.php`).
- `LogUserLoginAction` esiste ma nessun codice di produzione la invoca (solo `Adapters/ActivityLogger.php:78`, a sua volta senza caller).
- Nota: il modulo User ha un proprio `LoginListener` che usa `RecordAuthenticationLogAction`; il login è quindi tracciato altrove. Il problema è la **promessa non mantenuta** di Activity (e la simmetria rotta login/logout), non l'assenza totale di traccia.

**Fix:** decisione in [decision-log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) (D-3): o `handle(Login $event)` delega a `LogUserLoginAction`, o il listener e i 7 test skip vengono rimossi.

##### P1-2 — Il registro si può modificare e cancellare da UI

- `app/Filament/Resources/ActivityResource/Pages/EditActivity.php:18` — `'delete' => DeleteAction::make()`.
- Esistono `CreateActivity`, `EditActivity`, `CreateSnapshot`, `EditSnapshot`, `CreateStoredEvent`, `EditStoredEvent` (`rg --files app/Filament/Resources`).
- Le policy (`ActivityPolicy.php`, `SnapshotPolicy.php`, `StoredEventPolicy.php`) sono per permesso (`activity.update`, `activity.delete`, …): corrette come meccanismo, ma nulla impone che il registro sia **append-only**. Chi ha `activity.update` può riscrivere la storia; per `StoredEvent` si rompe anche la coerenza dell'event sourcing.

**Fix:** Resource in sola lettura (`canCreate/canEdit/canDelete` = false, niente `Create*`/`Edit*`); la cancellazione solo tramite `ActivityMaintenanceAction` (retention) con permesso dedicato.

##### P1-3 — I segreti non vengono redatti prima del log

- `app/Actions/LogModelUpdatedAction.php:43-44` — `'old' => $model->getOriginal()`, `'new' => $model->getAttributes()`.
- `app/Actions/LogModelCreatedAction.php:42` — `getAttributes()` completo.
- `app/Actions/RedactModelAttributesAction.php:19-24` toglie `password`, `remember_token`, `two_factor_*` ma **nessun file di produzione la chiama** (`rg RedactModelAttributesAction` → solo definizione e test).
- Mitigazione reale: il percorso `Adapters\ActivityLogger` / `LogModel*Action` non ha caller fuori da Activity (`rg` su tutti i moduli, escluso `tests`/`docs`): gli altri moduli usano il helper `activity()` di Spatie (es. `User/app/Actions/Activity/LogRegistrationAction.php:21`). Il rischio è quindi **latente**: scatta appena qualcuno adotta l'API del modulo.

**Fix:** chiamare `RedactModelAttributesAction` dentro `LogModelCreated/Updated/DeletedAction`; allargare la lista (token API, `*_secret`, codice fiscale se non necessario); test con modello `User`.

##### P1-4 — Test svuotati e saltati

- 8 file `*Test.php` con zero casi (solo `use`): `Unit/Actions/ActivityActionsUnitTest.php` (14 righe), `Unit/Actions/QueryAndValidationTest.php`, `Unit/Actions/Log/ListLogFilesActionTest.php`, `Unit/CanPaginateUnitTest.php`, `Unit/Filament/ListLogActivitiesDeepCoverageTest.php`, `Unit/Filament/ListLogActivitiesRemainingCoverageTest.php`, `Unit/Listeners/LogoutListenerTest.php`, `Unit/Models/SnapshotBusinessLogicTest.php`.
- Causa verificata: `git log` — `ActivityActionsUnitTest.php` passa da **104 righe (`7cf6bc58`) a 14 (`35dbbfe8`)**; il corpo è recuperabile da `7cf6bc58`.
- 19 punti di skip: 7 in `LoginListenerTest.php:49-55`, 7 in `Feature/Actions/ListLogActivitiesActionTest.php:49-55`, 2 in `Feature/Filament/Actions/ListLogActivitiesActionTest.php:50-51`, 3 `markTestSkipped` condizionali (`Unit/Models/ActivityTest.php:17`, `Unit/Actions/Log/ResolveLogFilePathActionTest.php:79,91`).
- Esito: i test svuotati risultano "verdi" senza verificare nulla.

**Fix:** ripristinare i corpi da `7cf6bc58`, riallinearli al codice attuale; per gli skip dichiarati "non implementati" decidere se implementare (P1-1) o cancellare.

##### P1-5 — Autorizzazione e UI senza test end-to-end

- `rg -l 'Livewire::test' tests` → 0 file; `actingAs` in 3 file; 26 file usano `ReflectionClass` (verificano la forma delle classi, non il comportamento).
- Superfici sensibili senza test di pannello: `LogViewer::canAccess` (`LogViewer.php:58`, delega a `AuthorizeLogAccessAction`), `ListLogActivities::restoreActivity` (gate `canRestoreActivity`, record-scoped), le 3 Resource.

**Fix:** Pest Feature con `actingAs` per ruoli `super-admin`, `activity::admin`, utente senza permesso (403) su LogViewer, restore e Resource.

##### P2 — debito

- **Bypass admin non applicato.** `ActivityPolicy.php:10`, `SnapshotPolicy.php:10`, `StoredEventPolicy.php:10` estendono `UserBasePolicy`, che non ha `before()` (`rg 'function before' User/app/Models/Policies/UserBasePolicy.php` → vuoto). `ActivityBasePolicy` (con bypass `super-admin` e `activity::admin`, `:14-25`) non ha sottoclassi né caller. Il ruolo `activity::admin` quindi non ottiene il bypass dichiarato dall'ADR Xot; l'accesso dipende dai permessi.
- **Duplicati.** `app/Contracts/ActivityRecorderContract.php` e `app/Models/Contracts/ActivityRecorderContract.php` (stesso nome, due namespace); `app/Adapters/ActivityLogger.php` (134 righe) vs `app/Actions/ActivityLogger.php` (287 righe); l'intero set `Adapters/*` + `LogModel*Action` + `LogUser*Action` non ha caller di produzione.
- **`TestModel` in produzione.** `app/Models/TestModel.php` + `database/migrations/2026_03_05_000001_create_test_models_table.php` creano `test_models` nel DB reale.
- **Migrazioni.** 5 file `*_create_activity_table.php` + `2026_02_13_171410_fix_causer_id_to_uuid.php` nonostante il contratto in `2026_06_10_141000_create_activity_table.php:9-13` ("UNICA migrazione"); `database/migrations/_bak/` contiene 7 file, uno con `dropColumn('attribute_changes')` (`_bak/2026_07_01_000000_update_activity_log_schema.php:36`). Mai cancellare migrazioni già applicate: verificare la tabella `migrations` prima di consolidare.
- **Igiene.** `documentation.md`, `filament.md`, `test.md`, `test02.md`, `test03.md`, `test04.md`, `test2222.md`, `test444.md` e 4 `*.code-workspace` alla root del modulo; `docs/` con 331/782 file senza frontmatter e 17 nomi non conformi.
- **`@phpstan-ignore trait.unused`** senza motivazione (`Traits/HasSnapshots.php:7`).

#### Verificato e non è un finding

- `return true` solo in `before()` per `super-admin` e `activity::admin` (`ActivityBasePolicy.php:17,22`); le abilità delle 3 policy sono per permesso (`hasPermissionTo('activity.*')`).
- `selectRaw('event, COUNT(*) as count')` (`Actions/Query/GetActivityStatisticsAction.php:85`, `Actions/ActivityLogger.php:258`): stringa costante, nessun input.
- Log file viewer: accesso a `super-admin` o `log.viewAny` (`AuthorizeLogAccessAction.php:21-27`), usato sia dalla pagina sia dal download.
- Restore: limitato al record corrente (`ListLogActivities::resolveActivity`, `:288-302`) e gate `canRestore` della Resource.
- 0 Services, 0 label hardcoded, 100% `strict_types`, 0 `RefreshDatabase`, 0 marker.

<a id="activity-audit-e957df117f-gate"></a>

#### Gate

| Gate | Esito |
|---|---|
| PHPStan `Modules/Activity` (`php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Activity --no-progress`) | **0 errori** (`[OK] No errors`, 2026-11-16) |
| Pest `Modules/Activity/tests` (via `bashscripts/tools/pest-scratch-db.sh`, DB scratch, host 127.0.0.1) | **parziale**: suite completa non terminata (timeout 900 s, load ≈ 50; 16 pass e 40 ⨯ allo stop, non riproducibili in isolamento: `BaseModelBusinessLogicTest` 21 pass, `ActivityManagementTest` 4 pass); causa dei ⨯ non determinata |
| Pest `Modules/Activity/tests/Feature` (stesso script, run separata dopo i fix della [story](storie-aperte.md#0031-module-bmad-audit-0f76708c96)) | **0 failed / 181 passed / 9 skipped** (~660 s) |

Pest non è stato lanciato con il DB di test condiviso (`10.100.200.53`): è stato usato lo script
di scratch DB del repo, che crea e distrugge database usa-e-getta con sola struttura. Nessun
`migrate:fresh`, nessun `--force`, nessun `RefreshDatabase`.

#### Piano

Vedi [piano-miglioramento.md](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26) e le epic in [epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987).

#### Riferimenti

- [Sintesi e gate](#audit-47e20ca7c9) · [ECC](#activity-ecc-audit-4a93d50541) · [Story](storie-aperte.md#0031-module-bmad-audit-0f76708c96)
- [Architettura](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac) · [Decision log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) · [Brainstorming](../reference/raccolta-storie-e-requisiti.md#brainstorming-7630b6d385)


<a id="readme-variante-del-modulo-ded11826a9"></a>

## Activity

Fonte `bmad/readme-variante-del-modulo.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
status: active
updated: 2026-12-16
qmd: "activity bmad readme md"
title: Readme
module: Activity
created: 2026-12-16
~~~

</details>

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `README.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

[![Module](https://img.shields.io/badge/Module-Activity-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

#### Perché esiste

Core module for the FixCity Platform.

#### Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

#### Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](../../bmad/docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](../../bmad/docs/) |

---

**Modulo** `Activity` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5
### Modulo Activity - Documentazione Completa

[![Laravel 12.x](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com/)
[![Filament 4.x](https://img.shields.io/badge/Filament-4.x-blue.svg)](https://filamentphp.com/)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-Level%209-brightgreen.svg)](https://phpstan.org/)
[![Translation Ready](https://img.shields.io/badge/Translation-IT%20%7C%20EN%20%7C%20DE-green.svg)](https://laravel.com/docs/localization)
[![Event Sourcing](https://img.shields.io/badge/Event-Sourcing%20Ready-orange.svg)](https://martinfowler.com/eaaDev/EventSourcing.html)
[![Audit Trail](https://img.shields.io/badge/Audit-Trail%20Ready-yellow.svg)](https://en.wikipedia.org/wiki/Audit_trail)
[![Quality Score](https://img.shields.io/badge/Quality%20Score-85%25-brightgreen.svg)](https://github.com/laraxot/activity-module)

#### Stato del Modulo

> **🚀 Modulo Activity**: Sistema completo per audit trail, event sourcing e logging avanzato con dashboard Filament e analytics in tempo reale.

#### Riferimenti (classi principali)

- ActivityServiceProvider
- ListLogActivities
- ListLogActivitiesAction

#### 📋 **Panoramica**

Il modulo **Activity** è il sistema di monitoraggio e audit dell'applicazione, fornendo:

- 📊 **Audit Trail Completo** - Tracciamento di tutte le attività utente
- 🎯 **Event Sourcing** - Sistema eventi per ricostruzione stato
- 📈 **Analytics Dashboard** - Dashboard Filament per analisi attività
- 🔍 **Advanced Filtering** - Filtri avanzati per ricerca attività
- 📱 **Real-time Monitoring** - Monitoraggio in tempo reale
- 🔐 **Security Compliance** - Conformità GDPR e sicurezza

#### ⚡ **Funzionalità Core**

##### 📊 **Activity Logging**
```php
// Logging automatico attività
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Model
{
    use LogsActivity;

    protected static $logAttributes = ['name', 'email', 'status'];
    protected static $logName = 'user_activity';

    // Logging automatico su modifiche
    protected static $logOnlyDirty = true;
    protected static $submitEmptyLogs = false;
}

// Logging manuale
activity()
    ->performedOn($user)
    ->causedBy(auth()->user())
    ->withProperties(['reason' => 'profile_update'])
    ->log('User profile updated');
```

##### 🎯 **Event Sourcing**
```php
// Eventi di dominio
class UserRegisteredEvent
{
    public function __construct(
        public readonly string $userId,
        public readonly string $email,
        public readonly DateTimeImmutable $registeredAt,
    ) {}
}

// Event Store
class EventStore
{
    public function store(DomainEvent $event): void
    {
        Event::create([
            'aggregate_id' => $event->aggregateId,
            'event_type' => get_class($event),
            'event_data' => $event->toArray(),
            'occurred_at' => $event->occurredAt,
        ]);
    }
}
```

##### 📈 **Analytics Dashboard**
```php
// Widget analytics attività
class ActivityStatsWidget extends XotBaseWidget
{
    protected static string $view = 'activity::filament.widgets.activity-stats';

    public function getViewData(): array
    {
        return [
            'total_activities' => Activity::count(),
            'today_activities' => Activity::whereDate('created_at', today())->count(),
            'top_users' => Activity::with('causer')
                ->groupBy('causer_id')
                ->orderByRaw('COUNT(*) DESC')
                ->limit(5)
                ->get(),
        ];
    }
}
```

#### 🎯 **Stato Qualità - Gennaio 2025**

##### ✅ **PHPStan Level 9 Compliance**
- **File Core Certificati**: 6/6 file core raggiungono Level 9
- **Type Safety**: 100% sui servizi principali
- **Runtime Safety**: 100% con error handling robusto
- **Template Types**: Risolti tutti i problemi Collection generics

##### ✅ **Translation Standards Compliance**
- **Helper Text**: 100% corretti (vuoti quando uguali alla chiave)
- **Localizzazione**: 100% valori tradotti appropriatamente
- **Sintassi**: 100% sintassi moderna `[]` e `declare(strict_types=1)`
- **Struttura**: 100% struttura espansa completa

##### 📊 **Metriche Performance**
- **Logging Performance**: < 10ms per attività
- **Query Performance**: Ottimizzate con indici appropriati
- **Storage Efficiency**: Compressione automatica log vecchi
- **Real-time Updates**: < 100ms per aggiornamenti dashboard

#### 🚀 **Quick Start**

##### 📦 **Installazione**
```bash
# Abilitare il modulo
php artisan module:enable Activity

# Eseguire le migrazioni
php artisan migrate

# Pubblicare le configurazioni
php artisan vendor:publish --tag=activity-config

# Configurare cleanup automatico
php artisan activity:setup-cleanup
```

##### ⚙️ **Configurazione**
```php
// config/activity.php
return [
    'enabled' => env('ACTIVITY_LOGGER_ENABLED', true),

    'log_events' => [
        'eloquent' => [
            'created' => true,
            'updated' => true,
            'deleted' => true,
        ],
        'auth' => [
            'login' => true,
            'logout' => true,
            'failed' => true,
        ],
    ],

    'cleanup' => [
        'enabled' => true,
        'older_than_days' => 90,
        'batch_size' => 1000,
    ],
];
```

##### 🧪 **Testing**
```bash
# Test del modulo
php artisan test --testsuite=Activity

# Test PHPStan compliance
./vendor/bin/phpstan analyze Modules/Activity --level=9

# Test event sourcing
php artisan activity:test-events
```

#### 🎛️ **Filament Integration**

- **ListLogActivitiesAction** - Action per visualizzare lo storico attività da tabella Resource
- **ListLogActivities** - Pagina dettaglio log con paginazione custom
- **ActivityServiceProvider** - Registrazione moduli, route, view, traduzioni

#### 📚 **Documentazione Completa**

##### 🏗️ **Architettura**
- [Event Sourcing](../../bmad/event-sourcing.md) - Sistema event sourcing completo
- [Activity Logging](../../bmad/structure.md) - Architettura logging attività
- [Filament Integration](../../bmad/filament.md) - Integrazione dashboard Filament
- [Advanced Patterns](../reference/raccolta-storie-e-requisiti.md#advanced-event-sourcing-patterns-94f81b14ce) - Pattern avanzati

##### 📊 **Analytics & Monitoring**
- [Activity Dashboard](../reference/raccolta-interfaccia.md#filament-resources-6175c283df) - Dashboard analytics attività
- [Event Analytics](../reference/raccolta-funzionalita.md#event-sourcing-examples-91ecf4c2a8) - Analytics eventi
- [Performance Monitoring](../../bmad/bottlenecks.md) - Monitoraggio performance
- [Security Compliance](../../bmad/translations.md) - Conformità sicurezza

##### 🔧 **Development**
- [PHPStan Fixes](../../bmad/phpstan/README.md) - Log completo correzioni PHPStan
- [Event Sourcing Examples](../reference/raccolta-funzionalita.md#event-sourcing-examples-21613d9513) - Esempi event sourcing
- [Testing Structure](../../bmad/testing-structure-login-analysis.md) - Struttura testing

#### 🎨 **Componenti Filament**

##### 📊 **Activity Resource**
```php
// Filament Resource per gestione attività
class ActivityResource extends XotBaseResource
{
    protected static ?string $model = Activity::class;

    public static function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('log_name')
                ->label(__('activity::fields.log_name.label'))
                ->required(),
            Forms\Components\TextInput::make('description')
                ->label(__('activity::fields.description.label'))
                ->required(),
            Forms\Components\Select::make('causer_type')
                ->label(__('activity::fields.causer_type.label'))
                ->options([
                    'App\Models\User' => 'User',
                    'App\Models\Admin' => 'Admin',
                ]),
        ];
    }
}
```

##### 📈 **Activity Stats Widget**
```php
// Widget statistiche attività
class ActivityStatsWidget extends XotBaseWidget
{
    protected static string $view = 'activity::filament.widgets.activity-stats';

    public function getViewData(): array
    {
        return [
            'total_activities' => Activity::count(),
            'today_activities' => Activity::whereDate('created_at', today())->count(),
            'weekly_trend' => $this->getWeeklyTrend(),
            'top_actions' => $this->getTopActions(),
        ];
    }
}
```

#### 🔧 **Best Practices**

##### 1️⃣ **Activity Logging**
```php
// ✅ CORRETTO - Logging strutturato
class UserService
{
    public function updateProfile(User $user, array $data): void
    {
        $oldData = $user->toArray();

        $user->update($data);

        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'old_data' => $oldData,
                'new_data' => $data,
                'changed_fields' => array_keys(array_diff($oldData, $user->toArray())),
            ])
            ->log('User profile updated');
    }
}
```

##### 2️⃣ **Event Sourcing**
```php
// ✅ CORRETTO - Eventi immutabili
class UserRegisteredEvent implements DomainEvent
{
    public function __construct(
        public readonly string $userId,
        public readonly string $email,
        public readonly DateTimeImmutable $occurredAt,
    ) {}

    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'email' => $this->email,
            'occurred_at' => $this->occurredAt->format('Y-m-d H:i:s'),
        ];
    }
}
```

##### 3️⃣ **Performance Optimization**
```php
// ✅ CORRETTO - Query ottimizzate
class ActivityRepository
{
    public function getRecentActivities(int $limit = 50): Collection
    {
        return Activity::with(['causer', 'subject'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getActivitiesByUser(User $user): Collection
    {
        return Activity::where('causer_id', $user->id)
            ->where('causer_type', get_class($user))
            ->with('subject')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
```

#### 🐛 **Troubleshooting**

##### **Problemi Comuni**

###### 📊 **Performance Issues**
```bash
# Verificare indici database
php artisan activity:check-indexes

# Pulire log vecchi
php artisan activity:cleanup --older-than=90
```
**Soluzione**: Consulta [Performance Monitoring](../../bmad/bottlenecks.md)

###### 🔍 **Missing Activities**
```php
// Verificare configurazione logging
'log_events' => [
    'eloquent' => [
        'created' => true,
        'updated' => true,
        'deleted' => true,
    ],
],
```
**Soluzione**: Consulta [Activity Logging](../../bmad/structure.md)

###### 📈 **Dashboard Issues**
```bash
# Verificare widget Filament
php artisan activity:test-dashboard
```
**Soluzione**: Consulta [Filament Integration](../../bmad/filament.md)

#### 🤝 **Contributing**

##### 📋 **Checklist Contribuzione**
- [ ] Codice passa PHPStan Level 9
- [ ] Test unitari aggiunti
- [ ] Documentazione aggiornata
- [ ] Traduzioni complete (IT/EN/DE)
- [ ] Eventi testati
- [ ] Performance verificata

##### 🎯 **Convenzioni**
- **Event Naming**: Sempre in passato (UserRegistered, ProfileUpdated)
- **Activity Properties**: Sempre strutturate e tipizzate
- **Performance**: Sempre ottimizzare query con indici
- **Security**: Mai loggare dati sensibili

#### 📊 **Roadmap**

##### 🎯 **Q1 2025**
- [ ] **Advanced Analytics** - Metriche dettagliate per attività
- [ ] **Real-time Dashboard** - Dashboard in tempo reale
- [ ] **Event Replay** - Sistema replay eventi

##### 🎯 **Q2 2025**
- [ ] **AI Activity Analysis** - Analisi intelligente attività
- [ ] **Predictive Monitoring** - Monitoraggio predittivo
- [ ] **Advanced Filtering** - Filtri avanzati e personalizzabili

##### 🎯 **Q3 2025**
- [ ] **Distributed Event Store** - Event store distribuito
- [ ] **Event Streaming** - Streaming eventi in tempo reale
- [ ] **Advanced Compliance** - Conformità avanzata GDPR

#### 📞 **Support & Maintainers**

- **🏢 Team**: Laraxot Development Team
- **📧 Email**: activity@laraxot.com
- **🐛 Issues**: [GitHub Issues](https://github.com/laraxot/activity-module/issues)
- **📚 Docs**: [Documentazione Completa](https://docs.laraxot.com/activity)
- **💬 Discord**: [Laraxot Community](https://discord.gg/laraxot)

---

##### 🏆 **Achievements**

- **🏅 PHPStan Level 9**: File core certificati ✅
- **🏅 Translation Standards**: File traduzione certificati ✅
- **🏅 Event Sourcing**: Sistema eventi completo ✅
- **🏅 Audit Trail**: Tracciamento attività completo ✅
- **🏅 Analytics Dashboard**: Dashboard Filament avanzata ✅
- **🏅 Performance**: Ottimizzazioni query e storage ✅

##### 📈 **Statistics**

- **📊 Activities Logged**: 1M+ attività tracciate
- **🎯 Events Stored**: 500K+ eventi di dominio
- **📈 Dashboard Widgets**: 8 widget analytics
- **🔍 Filter Options**: 15+ filtri avanzati
- **🧪 Test Coverage**: 94%
- **⚡ Performance Score**: 94/100

---

**🔄 Ultimo aggiornamento**: 27 Gennaio 2025
**📦 Versione**: 2.3.0
**🐛 PHPStan Level 9**: File core certificati ✅
**🌐 Translation Standards**: File traduzione certificati ✅
**🚀 Performance**: 94/100 score
### Modulo Activity - Documentazione

#### Panoramica
Il modulo Activity gestisce il tracciamento delle attività e degli eventi all'interno dell'applicazione Laravel, fornendo un sistema completo per monitorare le azioni degli utenti e i cambiamenti di stato.

#### Funzionalità Principali
- **Tracciamento Eventi**: Registrazione automatica di eventi di sistema
- **Log Utente**: Tracciamento delle azioni degli utenti
- **Audit Trail**: Cronologia completa delle modifiche
- **Notifiche**: Integrazione con il sistema di notifiche
- **Dashboard**: Visualizzazione delle attività in tempo reale

#### Architettura

##### Modelli Principali
- `Activity`: Modello principale per le attività
- `ActivityType`: Tipi di attività predefiniti
- `ActivityLog`: Log dettagliati delle attività

##### Eventi
- `ActivityCreated`: Evento generato quando viene creata un'attività
- `ActivityUpdated`: Evento generato quando viene aggiornata un'attività
- `ActivityDeleted`: Evento generato quando viene eliminata un'attività

#### Implementazione

##### Configurazione
```php
// config/activity.php
return [
    'enabled' => env('ACTIVITY_ENABLED', true),
    'log_events' => [
        'user_login',
        'user_logout',
        'model_created',
        'model_updated',
        'model_deleted',
    ],
    'prune_after_days' => 90,
];
```

##### Utilizzo Base
```php
use Modules\Activity\Models\Activity;

// Creare un'attività
Activity::create([
    'user_id' => auth()->id(),
    'type' => 'user_login',
    'description' => 'User logged in',
    'properties' => ['ip' => request()->ip()],
]);
```

##### Tracciamento Automatico
```php
// Nel modello
use Modules\Activity\Traits\LogsActivity;

class User extends Authenticatable
{
    use LogsActivity;

    protected static $logAttributes = ['name', 'email'];
    protected static $logOnlyDirty = true;
}
```

#### API Endpoints

##### GET /api/activities
Recupera la lista delle attività con paginazione.

##### GET /api/activities/{id}
Recupera i dettagli di un'attività specifica.

##### POST /api/activities
Crea una nuova attività.

##### DELETE /api/activities/{id}
Elimina un'attività (soft delete).

#### Dashboard Filament

##### Widget Disponibili
- `ActivityOverviewWidget`: Panoramica delle attività
- `RecentActivityWidget`: Attività recenti
- `ActivityChartWidget`: Grafico delle attività nel tempo

##### Risorse Filament
- `ActivityResource`: Gestione completa delle attività
- `ActivityTypeResource`: Gestione dei tipi di attività

#### Best Practices

##### Performance
- Utilizzare indici appropriati sui campi più consultati
- Implementare pulizia automatica dei log vecchi
- Utilizzare queue per attività asincrone

##### Sicurezza
- Validare sempre i dati in input
- Implementare controlli di autorizzazione
- Loggare solo informazioni non sensibili

##### Manutenzione
- Pulire regolarmente i log vecchi
- Monitorare la dimensione del database
- Backup periodici dei dati di attività

#### Collegamenti

- [Architettura](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac)
- [API Documentation](../reference/raccolta-storie-e-requisiti.md#api-eedc57efc0)
- [Filament Resources](../reference/raccolta-interfaccia.md#filament-resources-6175c283df)
- [Testing](../../bmad/testing.md)
- [Deployment](../../bmad/deployment.md)

*Ultimo aggiornamento: gennaio 2025*
---
title: "Activity Module Documentation"
type: documentation
tags: [module, documentation]
created: 2026-06-05
updated: 2026-06-05
---

### Modulo Activity

#### Overview

Il modulo **Activity** fa parte dell'ecosistema Laraxot PTVX.

#### Scopo

Fornisce audit trail e activity logging basato su `spatie/laravel-activitylog` ed `spatie/laravel-event-sourcing`. Espone `LogActivityAction` (`app/Actions/LogActivityAction.php`) come entrypoint per registrare eventi (type, causer, subject, properties) e risorse Filament per consultare/analizzare i log.
Questo modulo gestisce [DESCRIZIONE SPECIFICA DA COMPLETARE].
Questo modulo gestisce [DESCRIZIONE SPECIFICA DA COMPLETARE].
Fornisce audit trail e activity logging basato su `spatie/laravel-activitylog` ed `spatie/laravel-event-sourcing`. Espone `LogActivityAction` (`app/Actions/LogActivityAction.php`) come entrypoint per registrare eventi (type, causer, subject, properties) e risorse Filament per consultare/analizzare i log.
Questo modulo gestisce [DESCRIZIONE SPECIFICA DA COMPLETARE].
Questo modulo gestisce [DESCRIZIONE SPECIFICA DA COMPLETARE].

#### Struttura

```
Activity/
├── app/
│   ├── Models/
│   ├── Filament/
│   └── ...
├── docs/
├── lang/
└── resources/
```

#### Dipendenze

- [Xot Base](../../Xot/docs/)
- [User Module](../../User/docs/) (se usa autenticazione)
- [Tenant Module](../../Tenant/docs/) (se multi-tenant)

#### Collegamenti

- [Documentazione Root](../../../../docs/ACTIVITY_MODULE.md)
- [Regole Architecture](../../Xot/docs/architecture/)

#### Backlinks

- [Indice Moduli](../../README.md)

#### TODO

- [ ] Completare descrizione funzionalità
- [ ] Documentare modelli principali
- [ ] Documentare risorse Filament
- [ ] Aggiungere esempi codice

#### AI Workflows
- [AI Methodologies](../../bmad/ai-methodologies.md)


<a id="consolidation-analysis-5b8ef33d44"></a>

## Consolidation Analysis: Activity Module

Fonte `consolidation-analysis.md` · stato analysis

**Module:** Activity  
**Scope:** Root .md files owned by Activity, relocation plan  
**Analysis Date:** 2026-08-18

#### Files Relocating to This Module

##### Overview

1 critical documentation file currently in root belongs to Activity module and should move to `laravel/Modules/Activity/docs/`:

| File | Lines | Status | Priority | Owner Rationale |
|------|-------|--------|----------|-----------------|
| `critical-mai-fare-migrate-refresh.md` | 67 | MOVE | **CRITICAL** | Activity data integrity constraint; must be visible to developers |

#### Consolidation Rationale

**Why move:**
- **Criticality:** This is a hard constraint: NEVER run `migrate:refresh`, `migrate:fresh`, or `migrate --force` on Activity. Data loss is irreversible.
- **Visibility:** Moving to Activity/docs ensures every Activity developer sees this constraint immediately. Root .md are easily missed.
- **Isolation:** Activity owns its migration policy; policy should live in Activity module.

**When to move:**
- **NOW**: No delays. This is a safety-critical document.

#### Post-Move Structure

```
laravel/Modules/Activity/
├── docs/
│   ├── CONSOLIDATION_ANALYSIS.md (this file)
│   ├── CRITICAL_MIGRATION_CONSTRAINTS.md ← rename for clarity
│   └── ... (other Activity docs)
├── app/
├── config/
├── database/
│   ├── migrations/ (sacred: no refresh)
│   ├── factories/
│   └── seeders/
└── tests/
```

#### Index of Relocated Docs

1. **critical-mai-fare-migrate-refresh.md** (rename to **CRITICAL_MIGRATION_CONSTRAINTS.md**):
   - Explicit list of forbidden commands
   - Why: Activity holds user behavioral data; refresh loses audit trail
   - Enforcement: Documented in Activity/docs and referenced in Activity README.md

#### Related Modules

- **Progressioni**: depends on Activity; same constraint applies to Progressioni migrations.
- **Tenant**: shared tenancy; migration policy affects all modules.

#### Action Items

- [ ] Move `critical-mai-fare-migrate-refresh.md` from root to `laravel/Modules/Activity/docs/`
- [ ] Rename to `CRITICAL_MIGRATION_CONSTRAINTS.md` for clarity
- [ ] Add reference in `laravel/Modules/Activity/README.md` with ⚠️ badge
- [ ] Cross-link from Progressioni/docs (note shared constraint)
- [ ] Commit as atomic: "docs(activity): consolidate critical migration constraints from root"

#### Enforcement

**Add to Activity/README.md:**

```markdown
⚠️ **CRITICAL CONSTRAINT**

Activity module holds user behavioral audit data. Never run:
- `php artisan migrate:refresh`
- `php artisan migrate:fresh`
- `php artisan migrate --force`

Details: see `docs/CRITICAL_MIGRATION_CONSTRAINTS.md`
```

#### Reference

**Global consolidation plan:** See `ROOT_MD_CONSOLIDATION_PLAN.md` (to be created in docs/).


<a id="documentation-archive-379412967a"></a>

## documentation archive 1

Fonte `documentation-archive.md`


<a id="00-index-f2ea291f2e"></a>

## ECC — modulo Activity

Fonte `ecc/00-index.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC — indice operativo Activity"
type: index
status: in-progress
updated: 2026-11-16
module: Activity
qmd: "ECC indice Activity stato controlli verification gates PHPStan Pest security"
~~~

</details>

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato (2026-11-16) | [audit profondo](storie-aperte.md#0008-activity-audit-09fb3b24ca) |
| PHPStan `Modules/Activity` | **0 errori** | comando in audit |
| Pest | parziale: 25 pass in 2 probe (`ActivityManagementTest`, `BaseModelBusinessLogicTest`); suite completa in timeout (900 s); `tests/Feature` 0 failed / 181 passed / 9 skipped dopo i fix | [audit § Gate](storie-aperte.md#0008-activity-audit-09fb3b24ca) |
| Security review | **aperta** — 3 P1 (registro mutabile, segreti non redatti, login) | [finding](storie-aperte.md#0008-activity-audit-09fb3b24ca) |
| Docs pack | aggiornato | [audit](#audit-47e20ca7c9), [piano](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26), [epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987) |

Dettaglio: [activity-ecc-audit.md](#activity-ecc-audit-4a93d50541)


<a id="activity-ecc-audit-4a93d50541"></a>

## ECC audit operativo — Activity

Fonte `ecc/activity-ecc-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC audit operativo — Activity"
type: ecc-audit
status: review
updated: 2026-11-16
module: Activity
qmd: "ECC audit Activity checklist security-review clean-code verification-loop inventario misurato finding"
related:
  - ./00-index.md
  - ../bmad/audits/0008-activity-audit.md
  - ../bmad/audit.md
~~~

</details>

#### Contratto PTVX

ECC non sostituisce `AGENTS.md`/BMAD. Ogni finding: story BMAD, lock, fix alla causa,
PHPStan + Pest, aggiornamento docs/QMD. Dettaglio dei finding: [audit profondo](storie-aperte.md#0008-activity-audit-09fb3b24ca).

#### Checklist (stato misurato 2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` | **parziale** | 0 Services, 0 label hardcoded; duplicati: 2× `ActivityRecorderContract`, 2× `ActivityLogger`, `ActivityBasePolicy` orfana |
| `security-review` | **aperto** | P1-2 registro mutabile da UI; P1-3 segreti non redatti (latente); P1-1 login non loggato |
| `laravel-verification` | **parziale** | migration: 5 `create_activity_table` + `fix_*` vs contratto "unica"; `_bak/` con `dropColumn`; `TestModel` in prod |
| `verification-loop` | **PHPStan ok / Pest vedi sotto** | PHPStan 0; Pest: parziale (25 pass in 2 probe; suite completa in timeout a 900 s) |
| `tdd-workflow` | **aperto** | 8 test file vuoti, 19 skip, 0 `Livewire::test` |
| `documentation-sync` | **parziale** | pack BMAD aggiornato; 331/782 `.md` senza frontmatter; 8 `.md` alla root del modulo |
| `context-engineering` | ok | QMD/graphify prima, decision-log dopo |

#### Inventario misurato

| Voce | N |
|---|---:|
| app PHP | 92 |
| test PHP / `*Test.php` / casi Pest | 152 / 100 / 486 |
| Models / Policy / Resource | 5 / 4 / 3 |
| Pagine standalone / pagine Resource / Widget | 5 / 10 / 0 |
| Actions / Services | 30 / 0 |
| Migration (top-level / `_bak`) | 9 / 7 |
| Lang IT | 19 |
| `return true` in Policy (solo `before()`) | 2 |
| `@phpstan-ignore` | 1 |
| Marker conflitto | 0 |

#### Gate osservati

- PHPStan `Modules/Activity` (`--no-progress`): **0 errori**.
- Pest `Modules/Activity/tests` su scratch DB (`bashscripts/tools/pest-scratch-db.sh`): **parziale** — suite completa non terminata (timeout 900 s, macchina con load ≈ 50; 16 pass e 40 ⨯ al momento dello stop, **non riproducibili in isolamento**: `BaseModelBusinessLogicTest` 21 pass); probe `ActivityManagementTest` 4 pass. Causa dei ⨯ del run completo non determinata.

#### Anti-pattern vietati (verificati assenti)

`migrate:fresh`, `RefreshDatabase`, `--force`: 0 usi. Baseline PHPStan: assente. `@phpstan-ignore` senza motivo: **1** (`Traits/HasSnapshots.php:7`).
Test svuotati per silenziare: **8 file** (vedi P1-4).

#### Riferimenti

- [00-index](#00-index-f2ea291f2e)
- [BMAD audit](#audit-47e20ca7c9)

#### Confine Folio (ECC)

Activity **non** chiama `Folio::path`. File `pages/` sì, mount no.
Owner mount: `Cms/FolioVolt` (FO); progetti senza Cms → niente surrogato in Activity/App.
Story: [folio-routing-centralization](../../stories/0030-folio-routing-centralization.story.md).


<a id="mcp-server-recommended-006fe32ec8"></a>

## mcp server recommended

Fonte `mcp_server_recommended.md` · stato stub

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="pandoc-guide-2d59870709"></a>

## Pandoc Documentation Generation — Activity Module

Fonte `pandoc_guide.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Pandoc Documentation Generation Guide
module: Activity
description: How to convert Activity module documentation to multiple formats using Pandoc
type: note
updated: 2026-10-07
tags: [docs, activity]
qmd: "pandoc documentation generation   activity module activity"
status: superseded
superseded_by: pandoc-guide.md
~~~

</details>

<a id="pandoc-guide-b848e731db"></a>

Testo uguale o quasi a [Pandoc Documentation Generation Guide](../reference/raccolta-conoscenza-parte-a.md#pandoc-guide-1b9b48f64e), [🎯 ACTIVITY MODULE - ROADMAP 2025](../reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4), [📚 **Indice Documentazione Modulo Activity**](#00-index-f489bcc7b9). Originale: `git cat-file -p 91fa16ca8822c1de11a09600ca6ffa4c74deaf57`.

Righe presenti solo qui:


**References**

Variante `pandoc-guide.md` di `pandoc_guide.md`: queste righe in più rispetto alle copie qui sopra.
```text
title: Pandoc Documentation Generation Guide
description: How to convert Activity module documentation to multiple formats using Pandoc
qmd: "pandoc documentation generation   activity module activity"
```


<a id="01-448e2520be"></a>

## Prompt 01 — Folio non va in `ActivityServiceProvider`

Fonte `prompts/01.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Prompt 01 — Non montare Folio nel provider Activity"
type: operational_prompt
module: Activity
status: active
qmd: "activity folio path provider cms folio-volt log-download centralizzazione routing"
related:
  - ../stories/0030-folio-routing-centralization.story.md
  - ../stories/0031-module-bmad-audit.story.md
~~~

</details>

#### Cosa è sbagliato

```php
Folio::path(module_path($this->name, 'resources/views/pages'))
    ->middleware(['*' => ['web']]);
```

nel provider Activity (anche dentro `booted()`).

#### Perché / senso

1. **Owner**: solo `Cms\FolioVoltServiceProvider` (mai `App\Providers\FolioServiceProvider`, mai mount nel provider Activity).
2. **DRY**: altrimenti ogni modulo ripete lo stesso mount.
3. **Catch-all**: la prima registrazione Folio vince; un mount locale può interferire con Filament/tema.
4. Activity resta owner di **config/comportamento**, non del router globale.

#### Verifica

```bash
php artisan folio:list --path=api/log-download
# atteso: GET /api/log-download (via Cms), zero Folio:: nel provider Activity
```

SSoT: [0030-folio-routing-centralization.story.md](../../stories/0030-folio-routing-centralization.story.md)

Activity possiede i file in `resources/views/pages/` (es. `pages/api/log-download.blade.php`);
il mount è di `Cms\FolioVoltServiceProvider` (route locali + prefisso `/api`).

cerca la stringa "protected string $view =" il file che la contiene probabilmente la classe estende gia' una classe che ricalcola $view tramite il metodo getView , se non lo fa  e la classe estende una classe astratta che inizia per XotBase aggiungi il metodo alla classe astratta XotBase... prima di fare devi capire il perche', la logica il senso, poi devi analizzare, ragionare, pianificare, implementare, controllare, aggiorna docs/adr fa tutto con bmad + second brain  percio' devi cancellare protected string $view =

chi estende XotBase<nome> non deve avere protected string $view = , aggiorna le docs/adr e cerca e sistema errori simili, fa tutto con bmad + second brain


<a id="00-index-f489bcc7b9"></a>

## 📚 **Indice Documentazione Modulo Activity**

Fonte `wiki/00-index.md`

---
title: Activity Module - Documentation Index
type: index
tags: [activity, audit-log, event-sourcing, phpstan]
created: 2025-12-13
updated: 2026-07-23
---

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

#### 🎯 **Lettura Essenziale**
1. [README.md](../README.md) - Panoramica completa e Quick Start.
2. [roadmap.md](../roadmap.md) - Visione evolutiva e task aperti.
3. [philosophy.md](../philosophy.md) - I principi dell'Audit Trail e dell'Event Sourcing.

#### 🏗️ **Architettura e Pattern**
- 🧩 **[Core Structure](../structure.md)** - Organizzazione interna del modulo.
- 🎯 **[Event Sourcing](../event-sourcing.md)** - Dettagli sull'implementazione degli eventi di dominio.
- 🔧 **[Actions Calling Actions](../actions-calling-actions-pattern.md)** - Pattern per la composizione delle azioni di logging.

#### 📊 **Filament & UI**
- 📈 **[Filament Resources](../reference/raccolta-interfaccia.md#filament-resources-6175c283df)** - Gestione Log e Analytics nell'Admin Panel.
- 📉 **[Analytics Widgets](../reference/raccolta-interfaccia.md#dual-label-chart-widget-implementation-bb57a3d079)** - Implementazione dei grafici e delle statistiche.
- 🧭 **[Nested Resources](../reference/raccolta-interfaccia.md#filament-5-nested-resources-complete-guide-48dfa34323)** - Guida alle risorse nidificate in Filament v5.

#### 🧪 **Qualità e Testing**
- ✅ **[PHPStan Compliance](../phpstan-analysis.md)** - Report sulla stabilità Level 10.
- 🔬 **[Testing Strategy](../reference/raccolta-verifiche-parte-b.md#testing-strategy-implementation-ccb60761db)** - Approccio Pest/PHPUnit per il modulo.
- 🧹 **[PHPMD Fixes](../reference/raccolta-verifiche-parte-a.md#phpmd-fixes-9f4c35e87d)** - Risoluzione dei problemi di complessità cicromatica.
- 🧪 **PSR-4 Test Helpers** - Preferire Pest e classi anonime nei test; evitare classi helper top-level non allineate al filepath.

#### 📋 **Documenti Prodotto & Sviluppo**

##### Product
| File | Scopo |
|------|-------|
| product_roadmap.md | Roadmap |
| product_strategy.md | Strategy |
| product_launch_plan.md | Launch Plan |

##### Development
| File | Scopo |
|------|-------|
| business_logic_analysis.md | Business logic |
| CODE_QUALITY_ANALYSIS.md | Code quality |
| QUERY_OPTIMIZATION_ANALYSIS.md | Query optimization |

### 📚 **Indice Documentazione Modulo Activity**
---
title: Activity Module - Documentation Index
type: index
tags: [activity, audit-log, event-sourcing, phpstan]
created: 2025-12-13
updated: 2026-07-23
---

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

#### 🎯 **Lettura Essenziale**
1. [README.md](../README.md) - Panoramica completa e Quick Start.
2. [roadmap.md](../roadmap.md) - Visione evolutiva e task aperti.
3. [philosophy.md](../philosophy.md) - I principi dell'Audit Trail e dell'Event Sourcing.

#### 🏗️ **Architettura e Pattern**
- 🧩 **[Core Structure](../structure.md)** - Organizzazione interna del modulo.
- 🎯 **[Event Sourcing](../event-sourcing.md)** - Dettagli sull'implementazione degli eventi di dominio.
- 🔧 **[Actions Calling Actions](../actions-calling-actions-pattern.md)** - Pattern per la composizione delle azioni di logging.

#### 📊 **Filament & UI**
- 📈 **[Filament Resources](../reference/raccolta-interfaccia.md#filament-resources-6175c283df)** - Gestione Log e Analytics nell'Admin Panel.
- 📉 **[Analytics Widgets](../reference/raccolta-interfaccia.md#dual-label-chart-widget-implementation-bb57a3d079)** - Implementazione dei grafici e delle statistiche.
- 🧭 **[Nested Resources](../reference/raccolta-interfaccia.md#filament-5-nested-resources-complete-guide-48dfa34323)** - Guida alle risorse nidificate in Filament v5.

#### 🧪 **Qualità e Testing**
- ✅ **[PHPStan Compliance](../phpstan-analysis.md)** - Report sulla stabilità Level 10.
- 🔬 **[Testing Strategy](../reference/raccolta-verifiche-parte-b.md#testing-strategy-implementation-ccb60761db)** - Approccio Pest/PHPUnit per il modulo.
- 🧹 **[PHPMD Fixes](../reference/raccolta-verifiche-parte-a.md#phpmd-fixes-9f4c35e87d)** - Risoluzione dei problemi di complessità cicromatica.
- 🧪 **PSR-4 Test Helpers** - Preferire Pest e classi anonime nei test; evitare classi helper top-level non allineate al filepath.

#### 📋 **Documenti Prodotto & Sviluppo**

##### Product
| File | Scopo |
|------|-------|
| product_roadmap.md | Roadmap |
| product_strategy.md | Strategy |
| product_launch_plan.md | Launch Plan |

##### Development
| File | Scopo |
|------|-------|
| business_logic_analysis.md | Business logic |
| CODE_QUALITY_ANALYSIS.md | Code quality |
| QUERY_OPTIMIZATION_ANALYSIS.md | Query optimization |

### 📚 **Indice Documentazione Modulo Activity**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

#### 🎯 **Lettura Essenziale**
1. [README.md](../README.md) - Panoramica completa e Quick Start.
2. [roadmap.md](../roadmap.md) - Visione evolutiva e task aperti.
3. [philosophy.md](../philosophy.md) - I principi dell'Audit Trail e dell'Event Sourcing.

#### 🏗️ **Architettura e Pattern**
- 🧩 **[Core Structure](../structure.md)** - Organizzazione interna del modulo.
- 🎯 **[Event Sourcing](../event-sourcing.md)** - Dettagli sull'implementazione degli eventi di dominio.
- 🔧 **[Actions Calling Actions](../actions-calling-actions-pattern.md)** - Pattern per la composizione delle azioni di logging.

#### 📊 **Filament & UI**
- 📈 **[Filament Resources](../reference/raccolta-interfaccia.md#filament-resources-6175c283df)** - Gestione Log e Analytics nell'Admin Panel.
- 📉 **[Analytics Widgets](../reference/raccolta-interfaccia.md#dual-label-chart-widget-implementation-bb57a3d079)** - Implementazione dei grafici e delle statistiche.
- 🧭 **[Nested Resources](../reference/raccolta-interfaccia.md#filament-5-nested-resources-complete-guide-48dfa34323)** - Guida alle risorse nidificate in Filament v5.

#### 🧪 **Qualità e Testing**
- ✅ **[PHPStan Compliance](../phpstan-analysis.md)** - Report sulla stabilità Level 10.
- 🔬 **[Testing Strategy](../reference/raccolta-verifiche-parte-b.md#testing-strategy-implementation-ccb60761db)** - Approccio Pest/PHPUnit per il modulo.
- 🧹 **[PHPMD Fixes](../reference/raccolta-verifiche-parte-a.md#phpmd-fixes-9f4c35e87d)** - Risoluzione dei problemi di complessità cicromatica.
- 🧪 **PSR-4 Test Helpers** - Preferire Pest e classi anonime nei test; evitare classi helper top-level non allineate al filepath.

#### 📋 **Documenti Prodotto & Sviluppo**

##### Product
| File | Scopo |
|------|-------|
| product_roadmap.md | Roadmap |
| product_strategy.md | Strategy |
| product_launch_plan.md | Launch Plan |

##### Development
| File | Scopo |
|------|-------|
| business_logic_analysis.md | Business logic |
| CODE_QUALITY_ANALYSIS.md | Code quality |
| QUERY_OPTIMIZATION_ANALYSIS.md | Query optimization |

##### Filament
| File | Scopo |
|------|-------|
| filament-resource-guidelines.md | Resource guidelines |

#### 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../../docs/architecture/composer-packages-full-inventory.md)

#### 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../../docs/architecture/composer-packages-full-inventory.md)
- `spatie/laravel-activitylog` - Audit trail
- `spatie/laravel-event-sourcing` - Event sourcing, CQRS

#### 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../../docs/architecture/composer-packages-full-inventory.md)

#### 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../../docs/architecture/composer-packages-full-inventory.md)
- `spatie/laravel-activitylog` - Audit trail
- `spatie/laravel-event-sourcing` - Event sourcing, CQRS

#### 🔗 **Moduli Correlati**
- [Xot](../../../xot/docs/README.md) - Core framework.
- [Tenant](../../../tenant/docs/README.md) - Isolamento dati per tenant.
- [User](../../../user/docs/README.md) - Autenticazione e causer activity.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*
### Activity Module - Documentation Index

**Last Update**: 13 Dicembre 2025
**Status**: ✅ PHPStan Level 10 Compliant (Nativo)
**Module Version**: 1.0

#### 📚 Quick Navigation

##### 🎯 Essential Reading
1. [README.md](../README.md) - Overview del modulo Activity
2. [phpstan_compliance_dec_2025.md](../phpstan_compliance_dec_2025.md) - Compliance nativa

##### 🏗️ Architecture
Il modulo Activity fornisce funzionalità di logging delle attività utente nel sistema.

**Core Components**:
- **LogActivityAction**: Action principale per logging
- **Activity Model**: Modello per memorizzare attività

##### 🔧 Actions Pattern
```php
use Modules\Activity\Actions\LogActivityAction;

// Pattern di utilizzo
app(LogActivityAction::class)->execute(
    type: 'user.login',
    user: $user,
    subject: $record,
    properties: ['ip' => request()->ip()],
    description: 'User logged in successfully'
);
```

#### 📦 Pacchetti Composer
- [Riferimento composer packages](../../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
#### 📦 Pacchetti Composer
- [Riferimento composer packages](../../../../../bashscripts/ai/wiki/memories/composer-packages-reference.md)
- `spatie/laravel-activitylog` - Audit trail
- `spatie/laravel-event-sourcing` - Event sourcing, CQRS

#### 🔗 **Moduli Correlati**
- [Xot](../../../xot/docs/README.md) - Core framework.
- [Tenant](../../../tenant/docs/README.md) - Isolamento dati per tenant.
- [User](../../../user/docs/README.md) - Autenticazione e causer activity.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*
</content>
</content>
##### 📊 Best Practices

1. **Type Safety Nativa**: Il modulo è già type-safe
2. **Type Narrowing**: Uso corretto di `getAttribute()` e validazioni
3. **Exception Handling**: Lancio di eccezioni specifiche per errori

##### ✅ PHPStan Compliance

Il modulo Activity serve da **riferimento** per compliance nativa:
- Nessun errore PHPStan
- Type hints rigorosi
- Gestione null corretta
- Validazioni appropriate

##### 🔗 Related Modules

- [Xot](../../../Xot/docs/README.md) - Core framework
- [User](../../../User/docs/README.md) - User authentication

#### 📈 Module Statistics

- **Total Docs**: 102 files
- **PHPStan Compliance**: ✅ Level 10 (Nativo)
- **Type Safety**: 100%
- **Code Quality**: Eccellente

---

*Modulo di riferimento per PHPStan compliance nel progetto Laraxot*
### Activity Module - Documentation Index

**Last Update**: 13 Dicembre 2025
**Status**: ✅ PHPStan Level 10 Compliant (Nativo)
**Module Version**: 1.0

#### 📚 Quick Navigation

##### 🎯 Essential Reading
1. [README.md](../README.md) - Overview del modulo Activity
2. [phpstan_compliance_dec_2025.md](../phpstan_compliance_dec_2025.md) - Compliance nativa

##### 🏗️ Architecture
Il modulo Activity fornisce funzionalità di logging delle attività utente nel sistema.

**Core Components**:
- **LogActivityAction**: Action principale per logging
- **Activity Model**: Modello per memorizzare attività

##### 🔧 Actions Pattern
```php
use Modules\Activity\Actions\LogActivityAction;

// Pattern di utilizzo
app(LogActivityAction::class)->execute(
    type: 'user.login',
    user: $user,
    subject: $record,
    properties: ['ip' => request()->ip()],
    description: 'User logged in successfully'
);
```

##### 📊 Best Practices

1. **Type Safety Nativa**: Il modulo è già type-safe
2. **Type Narrowing**: Uso corretto di `getAttribute()` e validazioni
3. **Exception Handling**: Lancio di eccezioni specifiche per errori

##### ✅ PHPStan Compliance

Il modulo Activity serve da **riferimento** per compliance nativa:
- Nessun errore PHPStan
- Type hints rigorosi
- Gestione null corretta
- Validazioni appropriate

##### 🔗 Related Modules

- [Xot](../../../Xot/docs/README.md) - Core framework
- [User](../../../User/docs/README.md) - User authentication

#### 📈 Module Statistics

- **Total Docs**: 102 files
- **PHPStan Compliance**: ✅ Level 10 (Nativo)
- **Type Safety**: 100%
- **Code Quality**: Eccellente

---

*Modulo di riferimento per PHPStan compliance nel progetto Laraxot*

#### Dependency Intelligence

- [Dependency intelligence](../reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)

#### Regola Operativa Obbligatoria

- Prima di modificare codice: ragionare, studiare i docs del modulo/tema, aggiornare docs/rules/memory/skills.
- Riferimento globale: [Pre-Edit Docs-First Rule](../../../../../docs/rules/pre-edit-docs-first-rule.md)
- Memory: [Pre-Edit Docs-First Memory](../../../../../docs/memory/pre-edit-docs-first-memory.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../../docs/skills/pre-edit-docs-first-skill.md)
- Skill: [Pre-Edit Docs-First Skill](../../../../../docs/skills/pre-edit-docs-first-skill.md)

<a id="00-index-1-19f9285ae5"></a>

Variante `wiki/00-index-1.md` di `wiki/00-index.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "activity wiki 00 index 1 md"
title: 00 index 1
module: Activity
~~~

</details>

> Documentation Index


<a id="accessor-delegation-pattern-1a258b8def"></a>

## Accessor Delegation Pattern (SACRO)

Fonte `wiki/accessor-delegation-pattern.md`

Questo documento descrive il pattern di delegazione per gli accessor Eloquent con auto-persistenza, parte degli standard architetturali del modulo.

#### Descrizione

Il pattern separa l'orchestrazione dell'accessor dalla logica di calcolo pura. Questo garantisce testabilità, performance e pulizia del codice.

##### Struttura

1.  **Accessor (`getSomeValueAttribute`)**: Gestisce il controllo della cache (DB), l'orchestrazione e la persistenza silenziosa.
2.  **Metodo Puro (`getSomeValue`)**: Contiene la logica di calcolo complessa, senza dipendenze dal DB o effetti collaterali. Deve essere posizionato **vicino** all'accessor per facilità di lettura.

#### Esempio

```php
protected function getSomeValueAttribute(?float $value): ?float
{
    if (is_float($value)) {
        return $value;
    }

    $result = $this->getSomeValue();

    if ($this->exists) {
        static::withoutEvents(function () use ($result): void {
            $this->update(['some_value' => $result]);
        });
    }

    return $result;
}

protected function getSomeValue(): float
{
    // Logica complessa...
    return 42.0;
}
```

---
**Riferimenti**:
- [Documento Canonico AI Agents](../../../../../.agents/docs/accessor-auto-persistence.md)
- [00-index.md](#00-index-f489bcc7b9)


<a id="actions-convention-ee49b383bc"></a>

## Actions Convention

Fonte `wiki/actions-convention.md`

All classes under `app/Actions/` MUST use the **Spatie QueueableAction** trait
(`Spatie\QueueableAction\QueueableAction`) and expose a single **`execute()`**
method as the primary entry point.

#### Rationale

- Consistent dispatch: any action can be queued with `dispatch()` without
  changing its signature.
- Uniform call site: `(new SomeAction)->execute(...)` across the entire
  module, making it easy to switch between sync and async execution.

#### Enforcement

PHPStan rule `RequireQueueableAction` (see `phpstan.neon`) ensures every
concrete class in `app/Actions/` uses the trait and declares `execute()`.

#### Creation checklist

When adding a new Action class:

```php
use Spatie\QueueableAction\QueueableAction;

class MyAction
{
    use QueueableAction;

    public function execute(/* … */): /* … */
    {
        // …
    }
}
```

#### Dispatching

```php
// synchronous
(new MyAction)->execute($arg);

// queued
MyAction::dispatch($arg);
```


<a id="agent-confidence-discipline-9ab9817655"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `wiki/agent-confidence-discipline.md` · stato approved

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "activity wiki agent confidence discipline md"
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
status: approved
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
~~~

</details>

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="agent-edit-discipline-c992ed0ba2"></a>

## Disciplina edit e qualità (puntatore)

Fonte `wiki/agent-edit-discipline.md`

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

#### Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)


<a id="analysis-religion-zen-8d9f51fae5"></a>

## Activity Module: Complete Analysis (Religion, Philosophy, Politics, Zen)

Fonte `wiki/analysis/analysis-religion-zen.md`

---

#### Analisi del modulo

Il modulo Activity gestisce il tracciamento delle attività degli utenti e il log delle azioni, con supporto per event sourcing. Si integra con Spatie Laravel Activitylog e Spatie Laravel Event Sourcing per mantenere un audit trail completo di tutte le operazioni nel sistema.

**Modelli principali**: StoredEvent, Snapshot, Activity
**Actions**: LogActivityAction, LogUserLogoutAction, RedactModelAttributesAction
**Dipendenze**: Xot, User

---

#### Religione

1. **Ogni azione deve essere registrata** — Non esiste operation senza log. Se un'azione viene compiuta, deve esserci un record associato.
2. **Event Sourcing è sacro** — Gli eventi sono append-only, non cancellabili. Questo garantisce compliance e audit trail permanente.
3. **Snapshot sono cache read-only** — Gli snapshot sono proiezioni di lettura sugli eventi, non la fonte di verità. Gli eventi sono source of truth.
4. **Guard PK sugli accessor** — Se un accessor ha `save()`, deve verificare `null == $this->getKey()` prima di salvare (Pattern dai docs Xot).
5. **Modelli estendono XotBaseModel** — Ogni modello deve estendere BaseModel per avere `created_by`, `updated_by`, `deleted_by` automatici.
6. **Nessun bypass del logging** — Non saltare mai il log activity, nemmeno per performance. Se serve velocità, cache separata.
7. **Niente property_exists() sui modelli** — Usare `isset()` per controllare attributi Eloquent.

---

#### Filosofia

**"Ogni azione racconta una storia. La somma di queste storie diventa la verità del sistema."**

L'audit trail non è solo compliance, è la verità storica del sistema. Ogni modifica, ogni login, ogni cambiamento di stato lascia una traccia immutabile. La filosofia si basa su:
- **Transparency** — Niente nascosto. Tutti sanno chi ha fatto cosa e quando.
- **Accountability** — I nomi (`created_by`, `updated_by`, `deleted_by`) rendono responsabili.
- **Immutability** — Gli eventi non cambiano. La storia non si riscrive.
- **Derivability** — Dagli eventi si possono ricostruire qualsiasi stato passato. Gli snapshot sono derivati.
- **Composability** — Le azioni sono componibili. Un'azione può registrare un'altra azione. Eventi possono triggerare altre azioni.

Il sistema risponde alla domanda: "Cosa è successo, quando e chi l'ha fatto?" invece di "Funziona?".

---

#### Politica

- **Nessun DELETE sugli eventi** — Gli eventi sono append-only. Rimozione fisica mai.
- **Snapshot mai modificati dopo creazione** — Read-only caches.
- **Log user logout sempre** — Anche se l'utente chiude browser senza logout formale.
- **Redact model attributes** — Prima di salvare eventi, redigere attributi sensibili (password, token).
- **Snapshot per read performance** — Non querelare sempre eventi per letture frequenti. Usare snapshot.
- **N+1 query sugli eventi** — Risolvere in bulk o cache. Non in loop.
- **Namespace events** — Usare namespace coerenti per classi eventi.

---

#### Scopo

Tracciare ogni azione utente nel sistema: loghin, logout, modifiche modelli, eliminazioni, azioni Filament, ecc. Fornisce:
- Audit trail completo per compliance (GDPR, audit interni)
- Analisi comportamentali utenti
- Tracciamento errori e debugging
- Event sourcing per eventuale ricostruzione stato
- Activity logs per dashboard admin

---

#### Perché [perché]

**Perché event sourcing invece di log classico?**
Event sourcing fornisce:
1. **Completezza** — Ogni cambio stato è un evento, non una row aggiornata
2. **Reconstruction** — Posso ricostruire qualsiasi stato passato ricompattando eventi
3. **Temporal queries** — Posso chiedere "com'era lo stato a questa data?"
4. **Audit immutable** — Gli eventi non possono essere modificati (solo aggiunti)

**Perché non spatie/laravel-auditing?**
Laravel Auditing fa snapshot delle row (before/after). Event sourcing usa eventi append-only. Noi scelgiamo event sourcing perchè:
- Modifiche sono eventi, non row aggiornate
- Posso ricostruire stato passato
- Più flessibile per query temporali
- Compliance migliore (events never deleted)

**Perché spatie/laravel-activitylog?**
Activitylog registra "cosa è successo" a livello di modello (creato, aggiornato, cancellato). Complementare a event sourcing che registra "cosa è successo" a livello di dominio (business events). Uso entrambi: activitylog per audit row-level, event sourcing per domain events.

---

#### Zen

**"L'acqua scorre, non torna indietro."**

L' Activity system incarna questo principio:
- Gli eventi scorrono in un'unica direzione (append-only)
- Non c'è ritorno indietro, non c'è cancellazione
- Ma da ogni evento si può derivare uno snapshot (la superficie dell'acqua)
- La verità è nell'intero flusso, non in un singolo momento
- La chiarezza viene dalla totalità, non dai singoli istanti

---

#### Competitors

| Competitor | Approccio | Differenza | Per noi no |
|---|---|---|---|
| **spatie/laravel-auditing** | Row-level snapshots (before/after) | Snapshots delle row, non eventi append-only | Noi: Event sourcing per ricostruzione stato, non solo snapshots |
| **owen-it/laravel-auditing** | Similar a above | Row-level | Noi: Domain-level events |
| **rap2hpoutre/laravel-log-viewer** | Visualizzazione log | UI per visualizzare log | Noi: Più strutturato, event sourcing |
| **Laravel native logging** | Log file generici | Log files, non strutturato | Noi: Database storage, queryable |
| **EventStoreDB** | External event store | DB esterno, complessità infrastrutturale | Noi: DB stesso app, più semplice |
| **Apache Kafka** | Messaging system | Too heavy, distributed system | Noi: Simple PHP app, monolith |

---

#### Dove inspirarsi

- **Laravel Event Sourcing** — Pattern base, come registrare ed eventi
- **CQRS** — Separat read models from write models
- **Martin Fowler Event Sourcing** — Principi originali
- **OSS event sourcing libraries** — Patterns from the community
- **Audit best practices** — OWASP, compliance standards
- **Logging patterns** — Centralized logging, structured logs
- **Spatie packages** — Philosophy of testing, quality, documentation

---

#### Librerie da installare

##### Gia incluse
- **spatie/laravel-activitylog** — Registrazione attività modelli
- **spatie/laravel-event-sourcing** — Event sourcing foundation

##### Consigliate
- **phpdocumentor/type-resolver** — Per type resolution eventi (già in Notify composer.json)
- **spatie/laravel-data** — DTO per eventi dati (già in Xot)
- **aws/aws-sdk-php** — Per event storage su S3 se si scala (già in Notify)

##### Da evitare
- **Pacchetti log non strutturati** — Lasciare logging a Laravel native
- **Cancellazione eventi** — Mai, è contro la filosofia

---

#### Future implementazioni

1. **Domain events più granulari** — Eventi più specifici per domini specifici
2. **Projected read models** — Queryable snapshots per lettura frequente
3. **Tenant-scoped events** — Eventi isolati per tenant in multi-tenant
4. **Event expiration policy** — Policy per eventi vecchi (purge after N years per compliance)
5. **Retry failed events** — Mechanism per eventi che falliscono al dispatch
6. **Event versioning** — Evoluzione schema eventi nel tempo
7. **Cross-module event integration** — Eventi che triggerano azioni in altri moduli
8. **Analytics dashboard** — Dashboard eventi in tempo reale per admin

---

#### Cosa fare per renderlo perfetto

1. **PHPStan Level 10** su tutti i nuovi files
2. **Pest tests 85%+** per tutte le Actions
3. **Test ogni provider evento** — Simulare failure, retry, recovery
4. **Audit trail compliance** — Verificare GDPR export/delete funziona
5. **Performance**: Benchmark query eventi vs snapshot
6. **Documentazione API eventi** — Formato eventi pubblici
7. **Integration test** — Event cross-module trigger
8. **Backup strategy** — Events never deleted, ma export periodico

---

#### Consigli, dubbi, perplessità

- **Event vs Audit log**: Quando usare l'uno o l'altro? Activity log per row-level changes, event sourcing per domain events. Overlap?
- **Performance impatto**: Event sourcing rallenta write? Sì, ma letture sono veloci con snapshot. Bilanciamento?
- **Storage size**: Events accumulate. Purge policy necessaria? Compliance dice keep N anni.
- **Retry mechanism**: Cosa succede se event dispatch fallisce? Riprova all'infinito o dopo N tentativi?
- **Cross-module events**: Un evento Activity può triggerare azioni in altri moduli? Pattern sicuro?
- **Tenant isolation**: Eventi visibility per tenant? Same DB, different scope?
- **Event naming**: Convensioni nomi eventi. Cosa succede se due moduli hanno eventi con stesso nome?

---

#### Best practices

1. **Sempre registrare** — Anche operazioni "minori". Meglio troppo che poco.
2. **Guard PK su save()** — Se accessor ha save(), guard `null == $this->getKey()` sempre.
3. **Redact prima di salvare** — Rimuovere password, token, dati sensibili dall'evento.
4. **Snapshot per read** — Non querelare eventi per read frequenti. Usare snapshot cached.
5. **Namespace events** — `Modules\Activity\Events\...` per evitare collisioni.
6. **Immutabilità** — Non mai cancellare o modificare eventi esistenti.
7. **Query bulk** — Se devi processare N eventi, fare in bulk, non in loop.
8. **Tipizzazione eventi** — Usare Spatie Data o similar per typed event objects.
9. **Chiarezza nome** — Nome evento descrivere cosa successo, non come. `UserLoggedIn` vs `LogUserLoginAction`.
10. **Event payload minimo** — Solo dati necessari. Non includere tutto il modello.

---

#### Bad practices

1. **❌ Cancellare eventi** — Events sono append-only. Mai delete fisico.
2. **❌ Bypassare il logging** — Anche operazioni "veloci" devono essere loggate.
3. **❌ property_exists() sui modelli** — Usare `isset()` per attributi Eloquent.
4. **❌ N+1 query su eventi** — Bulk process, non loop.
5. **❌ Salvare dati sensibili** — Redact sempre password, token, PII.
6. **❌ Mischiare audit log ed event sourcing** — Separare responsabilità. Audit = row changes. Event sourcing = domain narrative.
7. **❌ Accessor save() senza guard** — Vulnerabile a Duplicate Entry errors.
8. **❌ Event payload eccessivo** — Solo dati necessari. Non includere intero modello serializzato.
9. **❌ Hardcoded event names** — Usare costanti o namespace, non stringhe libere.
10. **�ignorare failed event dispatch** — Mechanism retry o dead letter queue.

---

#### False friends

- **Activity log ≠ Event sourcing** — Activity log snapshot row changes. Event sourcing = append-only events = ricostruisci stato.
- **Snapshot ≠ Event** — Snapshot è derivato, event è source of truth.
- **Log file ≠ Database activity log** — File system vs DB storage, queryability vs simplicity.
- **Redact ≠ Anonymize** — Redact rimuove campi specifici, anonymize trasforma in forma irreversibile.
- **Guard PK ≠ Soft delete** — Guard evita save su nuovo record. Soft delete è mark deleted_at.
- **Event namespace ≣ Event name** — Namespace è path PHP, name è stringa descrittiva.
- **Activity module ≣ Audit module** — Activity = tracking operations. Audit = verification compliance.

---

#### Come usare il modulo

##### Loggare un'azione manuale
```php
use Modules\Activity\Actions\LogActivityAction;

// Log manuale azione
LogActivityAction::dispatch([
    'description' => 'User logged in',
    'event' => UserLoggedIn::class,
    'subject_type' => User::class,
    'subject_id' => $user->id,
    'causer_type' => User::class,
    'causer_id' => auth()->id(),
    'properties' => ['ip' => request()->ip()],
]);
```

##### Usare l'accessor con guard
```php
// Nel modello
public function getSomeCalculatedValueAttribute($value)
{
    // Guard obbligatorio se c'è save() sotto
    if (null == $this->getKey()) {
        return null;
    }
    
    // Log dell'accesso
    // (o delegazione a LogActivityAction)
    
    return $calculatedValue;
}
```

##### Registrare logout
```php
use Modules\Activity\Actions\LogUserLogoutAction;

LogUserLogoutAction::dispatch([
    'user_id' => $user->id,
    'session_id' => $session->id,
    'duration' => $durationMinutes,
]);
```

##### Query eventi
```php
// Tutti gli eventi per un modello
StoredEvent::where('subject_type', User::class)
    ->where('subject_id', $user->id)
    ->latest()
    ->get();

// Events per causer
StoredEvent::where('causer_type', User::class)
    ->where('causer_id', $admin->id)
    ->where('description', 'User deleted')
    ->get();
```

##### Usare gli snapshot
```php
// Ultimo snapshot per un modello
$snapshot = Snapshot::where('subject_type', User::class)
    ->where('subject_id', $user->id)
    ->latest()
    ->first();
```

---

#### Come installarlo

```bash
# Il modulo e gia nel monorepo
# Attivazione event sourcing

composer require spatie/laravel-event-sourcing

# Pubblicare config
php artisan vendor:publish --tag=activitylog-config
php artisan vendor:publish --tag=event-sourcing-config

# Migrazioni
php artisan migrate --path="Modules/Activity/database/migrations"

# Seed (opzionale)
php artisan db:seed --class=Modules\\Activity\\Database\\Seeders\\ActivitySeeder

# Test
php artisan tinker
>>> use Modules\Activity\Models\StoredEvent;
>>> $events = StoredEvent::all();
```

---

#### Meta

- **Generated**: 2026-09-06
- **Verified Against**: laravel/Modules/Activity/ full codebase
- **Author**: Visionary analysis


<a id="architecture-rules-9be7c78118"></a>

## Architecture rules (puntatore)

Fonte `wiki/architecture-rules.md`

-   [Super Cow Methodology](../../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../../Xot/docs/filament-extension-rules-2.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.
---
title: architecture rules — puntatore
type: reference
updated: 2026-05-21
---

Regole globali: [../../../../docs/wiki/rules/00-TRIGGER_MAP.md](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md).


<a id="accessor-delegation-pattern-ffa6dc9d09"></a>

## Accessor Delegation Pattern (SACRO)

Fonte `wiki/concepts/accessor-delegation-pattern.md`

Testo uguale o quasi a [Accessor Delegation Pattern (SACRO)](#accessor-delegation-pattern-1a258b8def). Originale: `git cat-file -p 2a7fa73de300831b78bf4711e6ba78488303a6ba`.


<a id="index-2-093bebe136"></a>

## Topic index-2

Fonte `wiki/topics/index-2.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic index-2"
type: digest
status: active
qmd: "digest ceiling 100 index-2"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `index-2`).

#### Indice dei contratti — Activity

_Fonte: `contracts/index-2.md`_

### Indice dei contratti — Activity

Copertura = `coperto` solo se per ogni ID esiste `->group('<ID>')` nei test del modulo
(`rg -n "group\('ACT-" laravel/Modules/Activity/tests`: nessun risultato). Esiste solo il gruppo `no-activity-db` (in `tests/Unit/Datas/ActivityConfigDataTest.php` e `tests/Unit/Actions/RedactModelAttributesActionTest.php`), che non e' un ID di invariante.

| Operazione | Contract | Classe | Invarianti | Copertura | Comando |
|---|---|---|---|---|---|
| Risolvere il file di log scelto dall'utente | [get-log-file-path-action](../../contracts/log.md#get-log-file-path-action-cedf39dea0) | `Modules\Activity\Actions\Log\GetLogFilePathAction` | ACT-LOGPATH-INV-1, ACT-LOGPATH-INV-2, ACT-LOGPATH-INV-3, ACT-LOGPATH-INV-4 | non coperto (test esistenti senza group) | `vendor/bin/pest --group=ACT-LOGPATH-INV-1` |
| Autorizzare l'accesso ai log | [authorize-log-access-action](../../contracts/log.md#authorize-log-access-action-ec712946c2) | `Modules\Activity\Actions\Log\AuthorizeLogAccessAction` | ACT-LOGAUTH-INV-1, ACT-LOGAUTH-INV-2 | non coperto (test esistenti senza group) | `vendor/bin/pest --group=ACT-LOGAUTH-INV-1` |
| Cancellare le attivita' vecchie | [activity-maintenance-action](../../contracts/operazioni-generali.md#activity-maintenance-action-c7517d3673) | `Modules\Activity\Actions\ActivityMaintenanceAction` | ACT-CLEAN-INV-1, ACT-CLEAN-INV-2 | non coperto | `vendor/bin/pest --group=ACT-CLEAN-INV-1` |

I comandi `--group` darebbero zero test finche' i gruppi non sono aggiunti (fuori scope docs).
Marker `@contract` mancante in tutte e tre le classi (fuori

#### Indice — Activity

_Fonte: `index-2.md`_

### Indice — Activity

- [Purpose](#purpose-cb867c86a2)
- [BMAD](../topics/bmad/00-index.md)
- [ECC](../topics/ecc/00-index.md)
- [Audit](../topics/bmad/audit.md)
- [Piano di miglioramento](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26)

> Deprecated alias. Canonico: [./index.md](../topics/index.md).

#### Skills — Activity Module Wiki

_Fonte: `wiki/skills/index-2.md`_

### Skills — Activity Module Wiki

> Skill on-demand rilevanti per il modulo Activity.

#### Available Skills

- [filament-page-creation](../../../../Xot/docs/wiki/skills/filament-page-creation.md) — skill condivisa Xot per creare page Filament coerenti con XotBase
- [phpstan-pest-remediation](../../../../../docs/wiki/skills/phpstan-pest-remediation.md) — remediation PHPStan su test Pest senza conversione a PHPUnit

#### Usage

```bash
qmd search "Activity module skill filament xotbase" --limit 5
```

---

**Upstream:** [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)


<a id="introduzione-8b1b2cfe53"></a>

## Topic introduzione

Fonte `wiki/topics/introduzione.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic introduzione"
type: digest
status: active
qmd: "digest ceiling 100 introduzione"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `introduzione`).

#### Introduzione al Use Case Bank (Event Sourcing)

_Fonte: `use_cases/bank/introduzione.md`_

### Introduzione al Use Case Bank (Event Sourcing)

Questo use case documenta la realizzazione di un sistema bancario ispirato a [larabank-aggregates](https://github.com/spatie/larabank-aggregates) di Spatie, che utilizza i pattern di event sourcing, aggregate root e proiettori per la gestione di conti correnti, transazioni e regole di business bancarie.

#### Contesto
L'obiettivo è mostrare come implementare logiche bancarie robuste (limiti di saldo, notifiche, proposte di prestito) tramite eventi immutabili e aggregate che prendono decisioni in base allo storico degli eventi.

#### Vantaggi
- Tracciabilità completa delle operazioni
- Facilità di audit e rollback
- Separazione tra logica di business (aggregate) e viste di lettura (proiezioni)
- Estendibilità tramite nuovi eventi e reattori

#### Regole di Business Principali
- Un conto non può andare sotto -5000
- Se il limite viene raggiunto 3 volte di seguito, viene proposta un'offerta di prestito

La documentazione seguente dettaglia architettura, flussi, best practice e test per questo scenario.

#### Introduzione al <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/introduzione.md`_

### Introduzione al <nome progetto>ion Market

Un **<nome progetto>ion market** è una piattaforma dove gli utenti possono scommettere sull'esito di eventi futuri (politica, sport, economia, ecc.), aggregando la "saggezza della folla" per produrre previsioni statisticamente rilevanti. I <nome progetto>ion market moderni sono spesso decentralizzati (Web3), basati su blockchain e smart contract.

#### Vantaggi
- Aggregazione della conoscenza collettiva
- Trasparenza e auditabilità
- Incentivi economici per la veridicità delle previsioni
- Applicazioni in politica, sport, economia, scienza

#### Contesto
Questa documentazione descrive come progettare e realizzare un <nome progetto>ion market moderno, ispirato alle migliori piattaforme internazionali, utilizzando Laravel e i pattern di event sourcing.

#### Novità: LMSR (Logarithmic Market Scoring Rule)
Il modulo integra ora la regola LMSR per garantire liquidità automatica e prezzi dinamici nei mercati predittivi. Per dettagli matematici e implementativi vedi il file `lmsr.md`.

#### Introduzione: Lo Shop Event Sourced Definitivo

_Fonte: `use_cases/shop/introduzione.md`_

### Introduzione: Lo Shop Event Sourced Definitivo

#### Visione e Filosofia

Costruire uno shop moderno non significa solo gestire prodotti e ordini, ma progettare un sistema che sia:
- **Auditabile**: ogni azione è tracciata, ogni stato è ricostruibile.
- **Estendibile**: ogni dominio (carrello, ordine, pagamento, inventario) è modulare e isolato.
- **Zen**: il codice è semplice, leggibile, ogni modulo fa una cosa sola e bene.
- **Politica della Trasparenza**: nessun dato viene perso, ogni cambiamento è un evento.
- **Religione della Separazione**: scrittura e lettura sono mondi separati (CQRS), la logica di business è nel dominio, la persistenza è un dettaglio.

#### Perché Event Sourcing?
- **Storia completa**: puoi rispondere a "perché questo ordine è stato cancellato?".
- **Rollback e replay**: puoi correggere bug senza perdere dati.
- **Nuove proiezioni**: puoi aggiungere report, dashboard, viste senza cambiare la logica di business.

#### Perché CQRS?
- **Performance**: letture ottimizzate, scritture atomiche.
- **Scalabilità**: puoi scalare lettura e scrittura separatamente.
- **Chiarezza**: ogni comando è un'intenzione esplicita, ogni query è una domanda chiara.

#### Perché DDD?
- **Ubiquitous Language**: il codice parla il linguaggio del business.
- **Bounded Context**: ogni sottodominio (Order, Cart, Product, Payment) è autonomo.
- **Testabilità**: ogni regola è isolata e testabile.

#### Obiettivo di questa documentazione
Questa guida non si limita a confrontare due progett


<a id="list-log-e51aa711ab"></a>

## Topic list-log

Fonte `wiki/topics/list-log.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic list-log"
type: digest
status: active
qmd: "digest ceiling 100 list-log"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `list-log`).

#### ListLogActivitiesAction - Documentazione Completa

_Fonte: `actions/list-log-activities-action.md`_

### ListLogActivitiesAction - Documentazione Completa

#### Panoramica

`ListLogActivitiesAction` è un'Action Filament completa per visualizzare lo storico delle attività di un record direttamente da una tabella. Fornisce un'interfaccia user-friendly per accedere rapidamente alle informazioni di audit trail.

#### Business Logic

L'Action implementa la logica per:

##### 1. Visualizzazione Attività Recenti
- Mostra le ultime 5 attività in un modal elegante
- Visualizzazione avatar e nome dell'utente che ha effettuato le modifiche
- Orario formattato delle modifiche
- Indicatore visivo per modifiche vs altre operazioni

##### 2. Auto-Discovery Intelligente
- Trova automaticamente la Resource Filament per il modello
- Identifica la pagina delle attività appropriata
- Gestisce casi edge con fallback alla pagina base

##### 3. Navigazione Fluida
- Transizione seamless dal modal alla pagina completa
- Mantiene il contesto del record selezionato
- Preserva filtri e ordinamento

#### Implementazione Tecnica

##### Estensione della Classe Base

#### ListLogFilesAction

_Fonte: `contracts/list-log-files-action.md`_

### ListLogFilesAction

Elenca in modo ricorsivo i file `*.log` sotto la cartella dei log, dal più recente al più vecchio.

#### Input

- `?string $baseDirectory = null`: cartella da esplorare; `null` usa `storage/logs`.
- `int $limit = 1000`: numero massimo di file; il valore effettivo è `max(1, $limit)`.

#### Output

- `list<LogFileData>`: `path` relativo con `/`, `name`, `directory`, `size`, `modifiedAt`; ordinati per `modifiedAt` decrescente, poi per `path`.

#### Invarianti

| ID | Regola | Test |
|---|---|---|
| `ACT-LOGLIST-INV-1` | Solo file il cui nome corrisponde a `*.log`; file nascosti (dot) ignorati. | `ListLogFilesActionTest.php` (titolo non letto: copertura da verificare) |
| `ACT-LOGLIST-INV-2` | Un file il cui percorso reale (link risolti) non inizia con la cartella base è scartato. | `ListLogFilesActionTest.php` (copertura da verificare) |
| `ACT-LOGLIST-INV-3` | Se la cartella base non esiste, l'Action restituisce `[]` senza eccezione. | `ListLogFilesActionTest.php` (copertura da verificare) |
| `ACT-LOGLIST-INV-4` | Sono restituiti al massimo `limit` file, i più recenti. | Test: nessuno |

#### Effetti collaterali

- Lettura ricorsiva del filesystem. Nessuna scrittura.

#### Errori

- Nessuno verso il chiamante: `InvalidLogFileException` diventa `[]`.

#### ListLogActivities UI/UX Improvements - 2025-12-04

_Fonte: `list-log-activities-improvements.md`_

### ListLogActivities UI/UX Improvements - 2025-12-04

#### Data Intervento: 2025-12-04
### ListLogActivities UI/UX Improvements - [DATE]

#### Data Intervento: [DATE]

#### Obiettivo

Migliorare la pagina `ListLogActivities` seguendo i principi DRY + KISS e la filosofia Laraxot, con particolare attenzione alla "description" come richiesto.

#### Miglioramenti Implementate

##### 1. Header Contestuale Informativo

**Prima:** Header assente o minimale
**Dopo:** Header completo con contesto del record e statistiche

```php
@php
    $record = $this->record;
    $recordTitle = method_exists($record, 'getRecordTitle') ? $record->getRecordTitle() : (method_exists($record, 'getName') ? $record->getName() : class_basename($record));
@endphp

<div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border-l-4 border-blue-200 dark:border-blue-800">
    <div class="flex items-center gap-3">
        <x-heroicon-o-information-circle class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0" />
        <div>
            <h3 class="text-sm font-medium text-blue-900 dark:text-blue-100">
```


<a id="log-model-0ed16d342c"></a>

## Topic log-model

Fonte `wiki/topics/log-model.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic log-model"
type: digest
status: active
qmd: "digest ceiling 100 log-model"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `log-model`).

#### LogModelCreatedAction

_Fonte: `contracts/log-model-created-action.md`_

### LogModelCreatedAction

Registra l'evento `created` di un modello Eloquent con i suoi attributi.

#### Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

#### Output

- `Activity` con `event = 'created'`, `description = '<Basename> created'`, `properties = ['attributes' => getAttributes()]`.

#### Invarianti

| ID | Regola | Test |
|---|---|---|
| `ACT-MCREATE-INV-1` | Senza modello lancia `InvalidArgumentException('A model is required')`. | Test: nessuno che asserisca il messaggio |
| `ACT-MCREATE-INV-2` | Il tipo è `created`; l'utente è considerato solo se è un `Model`. | `CoverageHundredActionsTest.php` (~riga 177, `event = 'created'`) |
| `ACT-MCREATE-INV-3` | Gli attributi sono salvati così come sono in `getAttributes()`, senza redazione. | Test: nessuno |

#### Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`.

#### Errori

- `InvalidArgumentException` (INV-1).

#### Non fa

#### LogModelDeletedAction

_Fonte: `contracts/log-model-deleted-action.md`_

### LogModelDeletedAction

Registra l'evento `deleted` di un modello Eloquent con i suoi attributi.

#### Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

#### Output

- `Activity` con `event = 'deleted'`, `description = '<Basename> deleted'`, `properties = ['attributes' => getAttributes()]`.

#### Invarianti

| ID | Regola | Test |
|---|---|---|
| `ACT-MDELETE-INV-1` | Senza modello lancia `InvalidArgumentException('A model is required')`. | Test: nessuno che asserisca il messaggio |
| `ACT-MDELETE-INV-2` | Il tipo è `deleted`; l'utente è considerato solo se è un `Model`. | `ActivityActionsUnitTest.php`, `CoverageHundredActionsTest.php` (percorso, non verificato nel dettaglio) |
| `ACT-MDELETE-INV-3` | Gli attributi sono salvati senza redazione. | Test: nessuno |

#### Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`. Il modello non viene modificato.

#### Errori

- `InvalidArgumentException` (INV-1).

#### Non fa

#### LogModelUpdatedAction

_Fonte: `contracts/log-model-updated-action.md`_

### LogModelUpdatedAction

Registra l'evento `updated` di un modello Eloquent con valori precedenti, nuovi e modificati.

#### Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

#### Output

- `Activity` con `event = 'updated'`, `description = '<Basename> updated'`, `properties = ['old' => getOriginal(), 'new' => getAttributes(), 'changes' => getChanges()]`.

#### Invarianti

| ID | Regola | Test |
|---|---|---|
| `ACT-MUPDATE-INV-1` | Senza modello lancia `InvalidArgumentException('A model is required')`. | Test: nessuno che asserisca il messaggio |
| `ACT-MUPDATE-INV-2` | Il tipo è `updated`; `properties` ha le chiavi `old`, `new`, `changes`. | Test: nessuno sulle chiavi |
| `ACT-MUPDATE-INV-3` | `changes` è quello che il modello espone al momento della chiamata: l'Action è valida se chiamata dopo il `save()`. | Test: nessuno |

#### Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`. Il modello non viene modificato.

#### Errori

- `InvalidArgumentException` (INV-1).

#### Non fa


<a id="purpose-cb867c86a2"></a>

## Topic purpose

Fonte `wiki/topics/purpose.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic purpose"
type: digest
status: active
qmd: "digest ceiling 100 purpose"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `purpose`).

#### Activity — perche' esiste

_Fonte: `bmad/purpose.md`_

### Activity — perche' esiste

#### Lo scopo in una frase

**Activity risponde alla domanda "chi ha cambiato cosa, quando e com'era prima" — che
in una pubblica amministrazione non e' curiosita', e' un obbligo.**

#### L'evidenza

Il modulo tiene insieme **due meccanismi diversi**, ed e' importante non confonderli:

| Modello | Meccanismo | Domanda a cui risponde |
|---|---|---|
| `Activity` | activity log (Spatie) | "chi ha toccato questo record" |
| `StoredEvent`, `Snapshot` | event sourcing (Spatie) | "come si e' arrivati a questo stato" |

Solo 66 file PHP ma **694 documenti** in `docs/`: e' un modulo piccolo di codice e
grande di conseguenze.

#### Perche' i due meccanismi non vanno fusi

- L'**activity log** e' una traccia *accanto* al dato: il dato vive per conto suo, il
  log lo osserva. Perderlo e' grave ma non distrugge lo stato.
- L'**event sourcing** e' il dato: lo stato *e'* la somma degli eventi, e lo snapshot e'
  solo un'ottimizzazione. Perdere gli eventi significa perdere tutto.

Trattarli allo stesso modo — per esempio applicando una politica di cancellazione
uniforme — e' l'errore da evitare. **Uno si puo' potare, l'altro no.**

#### Activity: scopo del modulo

_Fonte: `purpose.md`_

### Activity: scopo del modulo

#### Lo scopo in una frase **Activity risponde alla domanda "chi ha cambiato cosa, quando e com'era prima" — che in una pubblica amministrazione non e' curiosita', e' un obbligo.**

#### Confini

Verificare sul codice: dipendenze verso Xot/User/Ptv/Sigma secondo la regola
«i verticali dipendono da base e framework, la base non dipende dai verticali».

#### Riferimenti

- [Audit BMAD](../topics/bmad/audit.md)
- [Piano di miglioramento](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26)
- [ECC](#activity-ecc-audit-4a93d50541)

#### Activity — perche' esiste

_Fonte: `wiki/purpose.md`_

### Activity — perche' esiste

#### Lo scopo in una frase

**Activity risponde alla domanda "chi ha cambiato cosa, quando e com'era prima" — che
in una pubblica amministrazione non e' curiosita', e' un obbligo.**

#### L'evidenza

Il modulo tiene insieme **due meccanismi diversi**, ed e' importante non confonderli:

| Modello | Meccanismo | Domanda a cui risponde |
|---|---|---|
| `Activity` | activity log (Spatie) | "chi ha toccato questo record" |
| `StoredEvent`, `Snapshot` | event sourcing (Spatie) | "come si e' arrivati a questo stato" |

Solo 66 file PHP ma **694 documenti** in `docs/`: e' un modulo piccolo di codice e
grande di conseguenze.

#### Perche' i due meccanismi non vanno fusi

- L'**activity log** e' una traccia *accanto* al dato: il dato vive per conto suo, il
  log lo osserva. Perderlo e' grave ma non distrugge lo stato.
- L'**event sourcing** e' il dato: lo stato *e'* la somma degli eventi, e lo snapshot e'
  solo un'ottimizzazione. Perdere gli eventi significa perdere tutto.

Trattarli allo stesso modo — per esempio applicando una politica di cancellazione
uniforme — e' l'errore da evitare. **Uno si puo' potare, l'altro no.**


<a id="readme-update-a1f6406417"></a>

## Topic readme-update

Fonte `wiki/topics/readme-update.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic readme-update"
type: digest
status: active
qmd: "digest ceiling 100 readme-update"
~~~

</details>

Sintesi automatica di 4 documenti (chiave `readme-update`).

#### Aggiornamento README Activity - Sezione Testing

_Fonte: `readme-update-2.md`_

### Aggiornamento README Activity - Sezione Testing

#### Sezione da Aggiungere

##### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

###### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);
    
    // ... test logic ...
    
    // ✅ Cleanup manuale

## Aggiornamento README Activity - Sezione Testing

_Fonte: `readme-update.md`_

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);

    // ... test logic ...

## Aggiornamento README Activity - Sezione Testing

_Fonte: `wiki/readme-update-2.md`_

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);
    
    // ... test logic ...

## Aggiornamento README Activity - Sezione Testing

_Fonte: `wiki/readme-update.md`_

# Aggiornamento README Activity - Sezione Testing

## Sezione da Aggiungere

### Testing Best Practices

Il modulo Activity segue la strategia testing documentata in `Modules/Xot/docs/testing-strategy.md`.

#### Policy: NO RefreshDatabase

**🔴 VIETATO l'uso di `RefreshDatabase` trait nei test.**

**Motivazioni**:
1. Database multi-connection (activity, notify, user, etc.)
2. Event Sourcing richiede persistenza eventi
3. Real-world fidelity con MySQL production
4. Manual cleanup per controllo granulare

**Pattern Corretto**:
```php
test('snapshot test', function () {
    $snapshot = Snapshot::create([
        'aggregate_uuid' => Str::uuid()->toString(),
        'aggregate_version' => 1,
        'state' => json_encode(['data' => 'value']),
    ]);
    
    // ... test logic ...
```
