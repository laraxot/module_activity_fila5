---
title: "Contratti: operazioni generali — modulo Activity"
type: contract-group
module: Activity
owner: Activity
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Activity Contratti: operazioni generali contratto invarianti"
---

# Contratti: operazioni generali

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [<operazione> — contratto comportamentale](_template.md) · `contracts/_template.md` · stato proposed
- [ActivityLogger](#activity-logger-6c3ff51c92) · `contracts/activity-logger.md` · stato accepted
- [ActivityMaintenanceAction](#activity-maintenance-action-c7517d3673) · `contracts/activity-maintenance-action.md` · stato accepted
- [ApplyActivityConfigAction](#apply-activity-config-action-1653271170) · `contracts/apply-activity-config-action.md` · stato accepted
- [LogActivityAction](#log-activity-action-09609e9fdc) · `contracts/log-activity-action.md` · stato accepted
- [LogModelCreatedAction](#log-model-created-action-5bb32697e1) · `contracts/log-model-created-action.md` · stato accepted
- [LogModelDeletedAction](#log-model-deleted-action-6d65b26272) · `contracts/log-model-deleted-action.md` · stato accepted
- [LogModelUpdatedAction](#log-model-updated-action-1fff213f69) · `contracts/log-model-updated-action.md` · stato accepted
- [LogUserLoginAction](#log-user-login-action-39759707ec) · `contracts/log-user-login-action.md` · stato accepted
- [LogUserLogoutAction](#log-user-logout-action-70831ff48a) · `contracts/log-user-logout-action.md` · stato accepted
- [RecordSubjectActivityAction](#record-subject-activity-action-201bf29d9d) · `contracts/record-subject-activity-action.md` · stato accepted
- [RedactModelAttributesAction](#redact-model-attributes-action-6f8cacdd1c) · `contracts/redact-model-attributes-action.md` · stato accepted
- [RestoreActivityAction](#restore-activity-action-259c5df6f3) · `contracts/restore-activity-action.md` · stato accepted

<a id="activity-logger-6c3ff51c92"></a>

## ActivityLogger

Fonte `contracts/activity-logger.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ActivityLogger"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\ActivityLogger"
qmd: "contract ActivityLogger activity scrittura log login logout modello custom cleanOld statistiche ACT-LOGGER"
~~~

</details>

Facciata di scrittura e lettura del log attività: registra eventi generici e del modello e offre le query e la pulizia. La facciata pubblica è `Adapters/ActivityLogger` (`app/Adapters/ActivityLogger.php`), che delega qui.

### Input

- `log(string $type, mixed $user, ?Model $subject, ?array $properties, ?string $description)`: `$user` deve essere `UserContract` o `null`.
- `created|updated|deleted(Model $model, ?UserContract $user)`.
- `login|logout(UserContract $user)`.
- `custom(string $type, string $description, ?Model $subject, ?array $properties)`.
- `getUserActivities(UserContract, int $limit=50)`, `getModelActivities(Model, int $limit=50)`, `getByType(string, int $limit=50)`, `getRecent(int $limit=50)`.
- `cleanOld(int $days=90)`, `getStatistics(?UserContract)`.

### Output

- Eventi: `Activity` (creata). Query: `Collection<int, Activity>`. `cleanOld`: `int` (righe cancellate). `getStatistics`: array come `GetActivityStatisticsAction`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGGER-INV-1 | In `log()`, un `$user` non null che non è `UserContract` lancia `InvalidArgumentException('User must implement UserContract')`. Limite noto: il test asserisce il tipo di eccezione, non il messaggio (asserito solo per l'Adapter, `CoverageHundredActionsTest.php` riga 250). | ACT-LOGGER-INV-1 |
| ACT-LOGGER-INV-2 | `created()` produce un'attività con `event = 'created'`. | ACT-LOGGER-INV-2 |
| ACT-LOGGER-INV-3 | `cleanOld($days)` con `$days <= 0` lancia `InvalidArgumentException('Days must be positive')` prima di toccare il database. | — (non dimostrato) |
| ACT-LOGGER-INV-4 | `cleanOld()` cancella con una singola `DELETE` (non a blocchi) e restituisce il numero di righe. | — (non dimostrato) |
| ACT-LOGGER-INV-5 | `getStatistics()` calcola senza cache, a differenza di `GetActivityStatisticsAction`. | — (non dimostrato) |
| ACT-LOGGER-INV-6 | `getUserActivities`, `getByType`, `getRecent` rifiutano `limit <= 0`; `getModelActivities` non lo fa. | — (non dimostrato) |

### Effetti collaterali

- `log()`: `INSERT` in `activity_log` con `log_name = 'default'`, poi `Log::debug('Activity logged', ...)`. Il `causer_id` ricade su `Auth::id()` se non c'è utente, ma `causer_type` resta `null` (vedi `log-activity-action.md`).
- `created|updated|deleted`: delegano a `LogModelCreatedAction` / `LogModelUpdatedAction` / `LogModelDeletedAction`, quindi a `LogActivityAction`.
- `login|logout`: delegano a `LogUserLoginAction` / `LogUserLogoutAction`.
- `cleanOld()`: `DELETE` diretto, poi `Log::debug('Old activities cleaned', ...)`. Nessuna transazione, nessuna chunk.
- Nessun evento dispatchato dall'Action; gli eventi Eloquent di `Activity::create` restano quelli del modello.

### Errori

- `InvalidArgumentException`: utente non `UserContract` (`log`), `days <= 0` (`cleanOld`), limite non positivo nelle query che lo validano.
- Errori di database si propagano.

### Non fa

- Non redige gli attributi sensibili: `RedactModelAttributesAction` non è usata (vedi `redact-model-attributes-action.md`).
- Non valida il soggetto.
- Non è la stessa logica di `ActivityMaintenanceAction` (che cancella a blocchi) né di `GetActivityStatisticsAction` (che usa la cache): `cleanOld()` e `getStatistics()` sono duplicati divergenti.
- Anomalia: `causer_id` da `Auth::id()` senza `causer_type` (vedi `log-activity-action.md`).


<a id="activity-maintenance-action-c7517d3673"></a>

## ActivityMaintenanceAction

Fonte `contracts/activity-maintenance-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ActivityMaintenanceAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\ActivityMaintenanceAction"
qmd: "contract ActivityMaintenanceAction activity cleanup cancellazione vecchie attivita ACT-CLEAN-INV"
~~~

</details>

Cancella le attivita' piu' vecchie di N giorni, a blocchi. Raggiunta da `Adapters/ActivityLogger::cleanOld()` (`app/Adapters/ActivityLogger.php:124`).
Tensione da notare con l'[ADR append-oriented](../adr/0001-activity-audit-is-append-oriented.md): questa e' l'unica operazione che rimuove righe di audit.

### Input

- `int $days` (default 90): soglia di anzianita' in giorni.

### Output

- `int`: numero di attivita' cancellate.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-CLEAN-INV-1 | `$days <= 0` lancia `InvalidArgumentException('Days must be positive')` prima di toccare il database. | — (non dimostrato) |
| ACT-CLEAN-INV-2 | Vengono cancellate solo le attività con `created_at < now() - $days giorni`, a blocchi di 1000 (`chunkById`), per evitare lock lunghi. | — (non dimostrato) |

### Effetti collaterali

- `DELETE` fisico sulle righe selezionate: né `Activity` né il modello Spatie da cui estende usano `SoftDeletes` (`rg SoftDeletes` su `Modules/Activity/app` e sul vendor Spatie, 2026-11-26).
- `Log::debug('Old activities cleaned', ['deleted_count', 'older_than_days'])`.
- Nessuna transazione unica: un errore a meta' lascia cancellati i blocchi precedenti.

### Errori

- `InvalidArgumentException` (INV-1); le eccezioni del database si propagano.

### Non fa

- Non archivia ne' esporta le righe prima di cancellarle.
- Non filtra per `log_name`, soggetto o causer.
- Non tocca `StoredEvent` ne' `Snapshot`.


<a id="apply-activity-config-action-1653271170"></a>

## ApplyActivityConfigAction

Fonte `contracts/apply-activity-config-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ApplyActivityConfigAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Config\\ApplyActivityConfigAction"
qmd: "contract ApplyActivityConfigAction activity configurazione tenant config activitylog runtime boot ACT-CFG"
~~~

</details>

Copia nella configurazione runtime `activitylog.*` le impostazioni salvate dal tenant. Chiamata al boot da `ActivityServiceProvider` (riga 65).

### Input

- Nessuno. Legge il file di configurazione del tenant `ActivityConfigData::tenantConfigName()` tramite `GetTenantConfigArrayAction` (modulo Tenant).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-CFG-INV-1 | Se il file del tenant è vuoto, `config()` non cambia. | — (non dimostrato) |
| ACT-CFG-INV-2 | Sono copiate solo le chiavi presenti nel file salvato, con i valori di `ActivityConfigData`. Le chiavi assenti restano quelle di prima (es. `ACTIVITY_LOGGER_ENABLED`). | — (non dimostrato) |

### Effetti collaterali

- Scrive la configurazione runtime del processo (`config([...])`). Non scrive su disco né nel database.
- Legge il file di configurazione del tenant.

### Errori

- Nessuno dichiarato. Eccezioni della lettura del tenant si propagano.

### Non fa

- Non legge `config()` per le impostazioni salvate: legge il file, perché con `config:cache` un salvataggio non sarebbe visibile.
- Non valida i valori.


<a id="log-activity-action-09609e9fdc"></a>

## LogActivityAction

Fonte `contracts/log-activity-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — LogActivityAction"
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-11-26
action: "Modules\Activity\Actions\LogActivityAction"
tags: [contract, action, activity-log, audit]
qmd: "contract LogActivityAction activity activity_log causer subject properties type description"
related:
  - ../adr/0002-activity-models-on-dedicated-connection.md
  - ../../app/Actions/LogActivityAction.php
  - ../../tests/Unit/Actions/LogActivityActionConstructorTest.php
  - ../../tests/Unit/Actions/LogActivityActionExecuteValidationTest.php
~~~

</details>

Scrive una riga in `activity_log` (modello `Modules\Activity\Models\Activity`, connessione `activity`). E' il mattone di `LogModel*Action`, `LogUser*Action` e dell'adapter `ActivityLogger`. Si costruisce con `new`, non con `app()`.

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/LogActivityActionConstructorTest.php Modules/Activity/tests/Unit/Actions/LogActivityActionExecuteValidationTest.php`.

### Input

- Costruttore: `string $type` (non vuoto), `?Model $user` (il causer, deve essere `UserContract`), `?Model $subject`, `?array $properties`, `?string $description`.
- `execute()`: nessun argomento.

### Output

- L'`Activity` creata.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOG-INV-1 | `$type` vuoto lancia `InvalidArgumentException('Type cannot be empty')` nel costruttore. | ACTIVITY-LOG-INV-1 |
| ACTIVITY-LOG-INV-2 | Un `$user` non nullo che non e' `UserContract` lancia `InvalidArgumentException('User must implement UserContract')` in `execute()`. | ACTIVITY-LOG-INV-2 |
| ACTIVITY-LOG-INV-3 | `causer_id` e' l'id dell'utente passato; senza utente e' `Auth::id()` solo se int o stringa. `causer_type` e' la classe dell'utente passato, altrimenti `null`. | — (non dimostrato) |
| ACTIVITY-LOG-INV-4 | `description` di default `Activity: <type>`; `log_name` e `event` valgono il tipo. | — (non dimostrato) |

### Effetti collaterali

- `INSERT` in `activity_log` tramite `Activity::typedQuery()->create()`. Nessuna transazione esplicita, nessun evento dispatchato dall'Action.

### Errori

- `InvalidArgumentException` (INV-1, INV-2). Gli errori di database si propagano.
- Errori del DB (tabella mancante, colonna `attribute_changes` assente con Spatie v4+) escono: chi scrive in un contesto che non deve fallire (registrazione utente) verifica prima con `IsActivityLogSchemaWritableAction`.

### Non fa

- Non redige le `properties` (lo fanno le Action `LogModel*`; `RedactModelAttributesAction` esiste ma nessuna Action la chiama oggi: debito — `LogModelUpdatedAction` passa `getOriginal()` e `getAttributes()` interi, password e token compresi).
- Non verifica che la classe del subject esista.
- Non controlla `activitylog.enabled` e non accoda: scrive in modo sincrono nella richiesta corrente.
- Incoerenze note: `causer_id` puo' valorizzarsi da `Auth::id()` con `causer_type = null` (INV-3), e l'attivita' non compare in `GetUserActivitiesAction`; `log_name` vale il tipo qui mentre `Actions\ActivityLogger::log()` e `RecordSubjectActivityAction` usano `default`.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/LogActivityAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


<a id="log-model-created-action-5bb32697e1"></a>

## LogModelCreatedAction

Fonte `contracts/log-model-created-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — LogModelCreatedAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\LogModelCreatedAction"
qmd: "contract LogModelCreatedAction activity evento created modello attributi non redatti password ACT-MCREATE"
~~~

</details>

Registra l'evento `created` di un modello Eloquent con i suoi attributi.

### Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

### Output

- `Activity` con `event = 'created'`, `description = '<Basename> created'`, `properties = ['attributes' => getAttributes()]`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-MCREATE-INV-1 | Senza modello lancia `InvalidArgumentException('A model is required')`. | — (non dimostrato) |
| ACT-MCREATE-INV-2 | Il tipo è `created`; l'utente è considerato solo se è un `Model`. | — (non dimostrato) |
| ACT-MCREATE-INV-3 | Gli attributi sono salvati così come sono in `getAttributes()`, senza redazione. | — (non dimostrato) |

### Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`.

### Errori

- `InvalidArgumentException` (INV-1).

### Non fa

- Non redige password, `remember_token` o campi 2FA: `RedactModelAttributesAction` non è chiamata. Gli attributi finiscono in `properties` in chiaro (vedi report).


<a id="log-model-deleted-action-6d65b26272"></a>

## LogModelDeletedAction

Fonte `contracts/log-model-deleted-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — LogModelDeletedAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\LogModelDeletedAction"
qmd: "contract LogModelDeletedAction activity evento deleted modello attributi non redatti ACT-MDELETE"
~~~

</details>

Registra l'evento `deleted` di un modello Eloquent con i suoi attributi.

### Input

- Costruttore: `?Model $model`, `?Model $user`. `execute(?Model $model = null)`: se passato, prevale sul costruttore.

### Output

- `Activity` con `event = 'deleted'`, `description = '<Basename> deleted'`, `properties = ['attributes' => getAttributes()]`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-MDELETE-INV-1 | Senza modello lancia `InvalidArgumentException('A model is required')`. | — (non dimostrato) |
| ACT-MDELETE-INV-2 | Il tipo è `deleted`; l'utente è considerato solo se è un `Model`. | — (non dimostrato) |
| ACT-MDELETE-INV-3 | Gli attributi sono salvati senza redazione. | — (non dimostrato) |

### Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`. Il modello non viene modificato.

### Errori

- `InvalidArgumentException` (INV-1).

### Non fa

- Non distingue cancellazione soft da fisica.
- Non redige gli attributi sensibili (vedi `redact-model-attributes-action.md`).


<a id="log-model-updated-action-1fff213f69"></a>

## LogModelUpdatedAction

Fonte `contracts/log-model-updated-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — LogModelUpdatedAction"
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-11-26
action: "Modules\Activity\Actions\LogModelUpdatedAction"
tags: [contract, action, activity, gdpr]
qmd: "contratto log model updated action activity evento updated modello old new changes redazione segreti"
related:
  - ../../app/Actions/LogModelUpdatedAction.php
  - ../../tests/Unit/Actions/LogModelUpdatedActionTest.php
  - ../../tests/Unit/Actions/LogModelActionsRedactSecretsTest.php
~~~

</details>

Registra l'evento `updated` di un modello Eloquent con valori precedenti, nuovi e modificati. Le sorelle `LogModelCreatedAction` e `LogModelDeletedAction` seguono la stessa regola sui segreti. Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`.

### Input

- Costruttore: `?Model $model`, `?Model $user` (il causer, facoltativo). `execute(?Model $model = null)`: se passato, prevale sul costruttore; senza modello: `InvalidArgumentException`.

### Output

- `Activity` con `event = 'updated'`, `description = '<ClasseBase> updated'`, `properties = ['old' => ..., 'new' => ..., 'changes' => ...]` (da `getOriginal()`, `getAttributes()`, `getChanges()`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-MODEL-LOG-INV-1 | `old`, `new` e `changes` passano da `RedactModelAttributesAction`: mai `password`, `remember_token`, `two_factor_secret`, `two_factor_recovery_codes`. Vale anche per created e deleted. | ACTIVITY-MODEL-LOG-INV-1 |
| ACTIVITY-MODEL-LOG-INV-2 | Senza modello lancia `InvalidArgumentException('A model is required')`. Limite noto: `LogModelUpdatedActionTest.php` non asserisce questa eccezione. | — (non dimostrato) |
| ACTIVITY-MODEL-LOG-INV-3 | `changes` e' quello che il modello espone al momento della chiamata: l'Action e' valida se chiamata dopo il `save()`. | — (non dimostrato) |

### Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction` (connessione `activity`). Il modello non viene modificato.

### Errori

- `InvalidArgumentException('A model is required')` (INV-2).

### Non fa

- Non decide quando viene chiamata ne' quali modelli loggare: lo fa chi la invoca (observer, listener).
- Non toglie altri dati personali oltre ai segreti elencati (email e nome restano); per aggiungerne si estende `RedactModelAttributesAction`, non si filtra qui.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/LogModelUpdatedAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


<a id="log-user-login-action-39759707ec"></a>

## LogUserLoginAction

Fonte `contracts/log-user-login-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — LogUserLoginAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\LogUserLoginAction"
qmd: "contract LogUserLoginAction activity evento login utente causer subject ACT-LOGIN"
~~~

</details>

Registra il login di un utente. Il soggetto e il causer sono l'utente stesso.

### Input

- Costruttore: `?UserContract $user`. `execute(?UserContract $user = null)`: se passato, prevale sul costruttore.

### Output

- `Activity` con `event = 'login'`, `description = 'User logged in'`, `subject` e `causer` = l'utente.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGIN-INV-1 | Se l'utente risolto non è un `Model` lancia `InvalidArgumentException('User must implement UserContract and extend Model')`. | — (non dimostrato) |
| ACT-LOGIN-INV-2 | Il tipo è `login`; `subject_type` è la classe dell'utente. | — (non dimostrato) |

### Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`.

### Errori

- `InvalidArgumentException` (INV-1).

### Non fa

- Non verifica le credenziali né decide se l'accesso è avvenuto: registra soltanto.
- Il listener che la chiama non è in questo contract.


<a id="log-user-logout-action-70831ff48a"></a>

## LogUserLogoutAction

Fonte `contracts/log-user-logout-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — LogUserLogoutAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\LogUserLogoutAction"
qmd: "contract LogUserLogoutAction activity evento logout utente causer subject ACT-LOGOUT"
~~~

</details>

Registra il logout di un utente. Il soggetto e il causer sono l'utente stesso.

### Input

- Costruttore: `?UserContract $user`. `execute(?UserContract $user = null)`: se passato, prevale sul costruttore.

### Output

- `Activity` con `event = 'logout'`, `description = 'User logged out'`, `subject` e `causer` = l'utente.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGOUT-INV-1 | Se l'utente risolto non è un `Model` lancia `InvalidArgumentException('User must implement UserContract and extend Model')`. | — (non dimostrato) |
| ACT-LOGOUT-INV-2 | Il tipo è `logout`; `subject_type` è la classe dell'utente. | — (non dimostrato) |

### Effetti collaterali

- Un `INSERT` in `activity_log` tramite `LogActivityAction`.

### Errori

- `InvalidArgumentException` (INV-1).

### Non fa

- Non invalida la sessione.
- Il listener che la chiama non è in questo contract.


<a id="record-subject-activity-action-201bf29d9d"></a>

## RecordSubjectActivityAction

Fonte `contracts/record-subject-activity-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RecordSubjectActivityAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\RecordSubjectActivityAction"
qmd: "contract RecordSubjectActivityAction activity registrazione evento soggetto classe id senza istanza modello ACT-RECSUBJ"
~~~

</details>

Registra un evento su un soggetto identificato da classe e id, senza bisogno di un'istanza del modello.

### Input

- `class-string $subjectType`, `int|string $subjectId`, `string $event`, `?array $properties = null`, `?string $description = null`.

### Output

- `Activity` creata.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-RECSUBJ-INV-1 | Crea una riga con `subject_type`, `subject_id`, `event`, `properties`, `log_name = 'default'`; la descrizione di default è `<Basename> <event>`. | — (non dimostrato) |
| ACT-RECSUBJ-INV-2 | Non valorizza `causer_type` né `causer_id`, anche se c'è un utente autenticato. | — (non dimostrato) |

### Effetti collaterali

- Un `INSERT` in `activity_log` tramite `Activity::typedQuery()->create()`.

### Errori

- Nessuno dichiarato; errori di database si propagano.

### Non fa

- Non verifica che `$subjectType` sia una classe esistente né che `$subjectId` appartenga a un modello.
- Non redige `properties`.


<a id="redact-model-attributes-action-6f8cacdd1c"></a>

## RedactModelAttributesAction

Fonte `contracts/redact-model-attributes-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RedactModelAttributesAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\RedactModelAttributesAction"
qmd: "contract RedactModelAttributesAction activity redazione attributi sensibili password remember_token two_factor non applicata ACT-REDACT"
~~~

</details>

Rimuove dagli attributi di un modello le chiavi sensibili prima della persistenza nel log attività.

### Input

- `array<string, mixed> $attributes`.

### Output

- `array<string, mixed>`: l'array senza le chiavi `password`, `remember_token`, `two_factor_secret`, `two_factor_recovery_codes`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-REDACT-INV-1 | Rimuove esattamente le quattro chiavi di primo livello, con confronto case-sensitive. Limite noto: nessun test prova che il confronto sia case-sensitive. | ACT-REDACT-INV-1 |
| ACT-REDACT-INV-2 | Non modifica l'array in ingresso. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuno.

### Non fa

- Stato: nessun chiamante di produzione. `LogModelCreatedAction`, `LogModelUpdatedAction` e `LogModelDeletedAction` salvano gli attributi senza passare da qui, quindi le chiavi sensibili finiscono in `activity_log.properties`. Da correggere o da confermare come scelta (vedi report).
- Non redige chiavi annidate (es. dentro `properties` o JSON).


<a id="restore-activity-action-259c5df6f3"></a>

## RestoreActivityAction

Fonte `contracts/restore-activity-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RestoreActivityAction"
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-11-26
action: "Modules\Activity\Actions\RestoreActivityAction"
tags: [contract, action, activity-log, restore]
qmd: "contract RestoreActivityAction activity ripristino record valori precedenti update fillable pagina log"
related:
  - ../../app/Actions/RestoreActivityAction.php
  - ../../app/Filament/Pages/ListLogActivities.php
  - ../../tests/Unit/Actions/RestoreActivityActionExecuteTest.php
~~~

</details>

Riporta un record ai valori che aveva prima di una modifica, presi dalle `properties.old` di un'attivita'. Chiamata dalla pagina `ListLogActivities` (`app/Filament/Pages/ListLogActivities.php`, azione «ripristina» sulla cronologia di un record; sorgente `app/Actions/RestoreActivityAction.php`).

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/RestoreActivityActionExecuteTest.php`.

### Input

- `Model $record`: il record da aggiornare.
- `array<string, mixed> $oldProperties`: i valori da riportare, non vuoto.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-RESTORE-INV-1 | Il record riceve un solo `update()` con esattamente i valori passati: valgono `$fillable` e `$guarded` del modello. | ACTIVITY-RESTORE-INV-1 |
| ACTIVITY-RESTORE-INV-2 | Valori vuoti: eccezione prima di toccare il record (`Assert::notEmpty`). | ACTIVITY-RESTORE-INV-2 |
| ACTIVITY-RESTORE-INV-3 | Un errore dell'update esce come `Exception('Restore failed: <messaggio>')`, con codice `(int) getCode()` e l'eccezione originale come `previous`. | ACTIVITY-RESTORE-INV-3 |

### Effetti collaterali

- `UPDATE` del record di dominio: scattano eventi Eloquent, observer e, se il modello usa `LogsActivity`, una nuova attivita'. Nessuna transazione esplicita.

### Errori

- `Webmozart\Assert\InvalidArgumentException` per valori vuoti.
- `Exception('Restore failed: ...')` per errori di update (un codice SQL stringa diventa `0`).

### Non fa

- Non controlla i permessi: li controlla la pagina (`canRestoreActivity()`).
- Non filtra i campi: campi sensibili presenti nelle `properties` (password, token) verrebbero riscritti; l'`update` rispetta solo `$fillable`/`$guarded` del modello. La pulizia è del chiamante.
- Non apre transazioni.
- Non ripristina record cancellati con SoftDeletes: aggiorna solo record esistenti.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/RestoreActivityAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
