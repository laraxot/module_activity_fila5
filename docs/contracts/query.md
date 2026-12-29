---
title: "Contratti: query — modulo Activity"
type: contract-group
module: Activity
owner: Activity
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Activity Contratti: query contratto invarianti"
---

# Contratti: query

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [GetActivitiesByTypeAction](#get-activities-by-type-action-97c0a3c9fc) · `contracts/get-activities-by-type-action.md` · stato accepted
- [GetActivityStatisticsAction](#get-activity-statistics-action-30cf315dca) · `contracts/get-activity-statistics-action.md` · stato accepted
- [GetModelActivitiesAction](#get-model-activities-action-2ed580aa9f) · `contracts/get-model-activities-action.md` · stato accepted
- [GetRecentActivitiesAction](#get-recent-activities-action-73aaeb33a9) · `contracts/get-recent-activities-action.md` · stato accepted
- [GetSubjectActivityLogAction](#get-subject-activity-log-action-0dd7b1dae6) · `contracts/get-subject-activity-log-action.md` · stato accepted
- [GetUserActivitiesAction](#get-user-activities-action-56dfc110a1) · `contracts/get-user-activities-action.md` · stato accepted

<a id="get-activities-by-type-action-97c0a3c9fc"></a>

## GetActivitiesByTypeAction

Fonte `contracts/get-activities-by-type-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetActivitiesByTypeAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetActivitiesByTypeAction"
qmd: "contract GetActivitiesByTypeAction activity query attivita per tipo evento limite recenti ACT-QTYPE"
~~~

</details>

Restituisce le attività recenti con un dato `event`, con causer e soggetto caricati.

### Input

- `string $type`: tipo evento, non vuoto.
- `int $limit = 50`: numero massimo di righe, positivo.

### Output

- `Collection<int, Activity>`: dalla più recente, con `causer` e `subject` eager-loaded.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QTYPE-INV-1 | `$type === ''` lancia `InvalidArgumentException('Type cannot be empty')` prima di interrogare il database. | — (non dimostrato) |
| ACT-QTYPE-INV-2 | `$limit <= 0` lancia `InvalidArgumentException('Limit must be positive')`. | — (non dimostrato) |
| ACT-QTYPE-INV-3 | Filtro `event = $type`, ordine `created_at` decrescente, massimo `$limit` righe. | — (non dimostrato) |

### Effetti collaterali

Sola lettura: una query con eager loading di `causer` e `subject`. Nessuna scrittura.

### Errori

- `InvalidArgumentException` per tipo vuoto (INV-1) o limite non positivo (INV-2).

### Non fa

- Non filtra per causer o soggetto.
- Non pagina.

<a id="get-activity-statistics-action-30cf315dca"></a>

## GetActivityStatisticsAction

Fonte `contracts/get-activity-statistics-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetActivityStatisticsAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetActivityStatisticsAction"
qmd: "contract GetActivityStatisticsAction activity statistiche totale per tipo oggi settimana mese cache cinque minuti ACT-QSTATS"
~~~

</details>

Statistiche del log attività (totale, per tipo, oggi, settimana, mese) per la dashboard, con cache di 5 minuti per utente.

### Input

- `?UserContract $user = null`: se valorizzato, statistiche limitate alle attività causate da quell'utente.

### Output

- `array{total: int, by_type: array<string, int>, today: int, this_week: int, this_month: int}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QSTATS-INV-1 | Il risultato è in cache per 5 minuti sotto la chiave `activity.statistics.<id utente>` o `activity.statistics.global`. Utenti diversi non condividono la cache. | — (non dimostrato) |
| ACT-QSTATS-INV-2 | Un utente che non è un Eloquent `Model` lancia `InvalidArgumentException('User must be an Eloquent model')`, ma solo al calcolo: con cache calda non viene lanciata. | — (non dimostrato) |
| ACT-QSTATS-INV-3 | La forma del risultato è fissa; `by_type` ignora gli `event` vuoti. | — (non dimostrato) |
| ACT-QSTATS-INV-4 | Valori non numerici della cache sono normalizzati a `0`. | — (non dimostrato) |

### Effetti collaterali

- Scrittura nello store di cache applicativo (`Cache::remember`).
- Sei query di conteggio/aggregazione al primo accesso (totale, gruppo per tipo, oggi, settimana, mese).
- Nessuna invalidazione alla scrittura di nuove attività: i numeri possono restare vecchi fino a 5 minuti.

### Errori

- `InvalidArgumentException` (INV-2).

### Non fa

- Non invalida la cache quando si registra un'attività.
- La settimana segue `startOfWeek()`, quindi la configurazione locale dell'app (non verificata qui).
- `ActivityLogger::getStatistics()` calcola gli stessi numeri senza cache (vedi `activity-logger.md`).

<a id="get-model-activities-action-2ed580aa9f"></a>

## GetModelActivitiesAction

Fonte `contracts/get-model-activities-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetModelActivitiesAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetModelActivitiesAction"
qmd: "contract GetModelActivitiesAction activity query attivita di un modello soggetto subject_type subject_id ACT-QMODEL"
~~~

</details>

Restituisce le attività recenti il cui soggetto è un dato modello Eloquent.

### Input

- `Model $model`: modello soggetto; la classe è `$model::class`, la chiave `getKey()`.
- `int $limit = 50`: numero massimo di righe.

### Output

- `Collection<int, Activity>`: dalla più recente, con `causer` eager-loaded.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QMODEL-INV-1 | Filtro esatto su `subject_type = FQCN del modello` e `subject_id = chiave`, ordine `created_at` decrescente, massimo `$limit` righe. | — (non dimostrato) |

### Effetti collaterali

Sola lettura.

### Errori

- Nessuno proprio; le eccezioni del database si propagano.

### Non fa

- Non valida `$limit`: un valore `<= 0` non è rifiutato, a differenza di `GetRecentActivitiesAction`. Un limite negativo potrebbe non applicare il tetto (da verificare con la versione di Laravel in uso).
- Non normalizza la classe del soggetto: confronta il FQCN esatto.

<a id="get-recent-activities-action-73aaeb33a9"></a>

## GetRecentActivitiesAction

Fonte `contracts/get-recent-activities-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetRecentActivitiesAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetRecentActivitiesAction"
qmd: "contract GetRecentActivitiesAction activity query attivita recenti ultime limite ACT-QRECENT"
~~~

</details>

Restituisce le ultime attività registrate, senza filtri.

### Input

- `int $limit = 50`: numero massimo di righe, positivo.

### Output

- `Collection<int, Activity>`: dalla più recente, con `causer` e `subject` eager-loaded.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QRECENT-INV-1 | `$limit <= 0` lancia `InvalidArgumentException('Limit must be positive')` prima della query. | — (non dimostrato) |
| ACT-QRECENT-INV-2 | Nessun filtro, ordine `created_at` decrescente, massimo `$limit` righe. | — (non dimostrato) |

### Effetti collaterali

Sola lettura.

### Errori

- `InvalidArgumentException` (INV-1).

### Non fa

- Non filtra per utente, tipo o soggetto.

<a id="get-subject-activity-log-action-0dd7b1dae6"></a>

## GetSubjectActivityLogAction

Fonte `contracts/get-subject-activity-log-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetSubjectActivityLogAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetSubjectActivityLogAction"
qmd: "contract GetSubjectActivityLogAction activity log soggetto classe e id array attivita ACT-QSUBJECT"
~~~

</details>

Restituisce il log di un soggetto identificato da classe e id, come array, senza bisogno di un'istanza del modello.

### Input

- `string $modelClass`: FQCN del soggetto, usato così com'è (non verificato come classe esistente).
- `int|string $modelId`: chiave del soggetto.
- `int $limit = 500`: numero massimo di righe; non validato.

### Output

- `array<int, array<string, mixed>>`: per ogni attività, `toArray()` con le sole chiavi stringa, reindicizzato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QSUBJECT-INV-1 | Filtro `subject_type = $modelClass` e `subject_id = $modelId`, ordine `created_at` decrescente, massimo `$limit` righe. | — (non dimostrato) |
| ACT-QSUBJECT-INV-2 | Il risultato è un array indicizzato da zero, non una Collection. | — (non dimostrato) |

### Effetti collaterali

Sola lettura. Nessuna relazione caricata (nessun `with`).

### Errori

- Nessuno dichiarato; le eccezioni del database si propagano.

### Non fa

- Non valida `$modelClass` né `$limit`.
- Il risultato include tutti gli attributi di `Activity`, `properties` comprese, senza redazione (vedi `redact-model-attributes-action.md`).

<a id="get-user-activities-action-56dfc110a1"></a>

## GetUserActivitiesAction

Fonte `contracts/get-user-activities-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetUserActivitiesAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Query\\GetUserActivitiesAction"
qmd: "contract GetUserActivitiesAction activity query attivita causate da utente causer_id causer_type ACT-QUSER"
~~~

</details>

Restituisce le attività causate da un utente.

### Input

- `UserContract $user`: deve essere anche un Eloquent `Model`.
- `int $limit = 50`: numero massimo di righe, positivo.

### Output

- `Collection<int, Activity>`: dalla più recente, con `subject` eager-loaded.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-QUSER-INV-1 | Un utente che non è un `Model` lancia `InvalidArgumentException('User must be an Eloquent model')`. | — (non dimostrato) |
| ACT-QUSER-INV-2 | `$limit <= 0` lancia `InvalidArgumentException('Limit must be positive')`. | — (non dimostrato) |
| ACT-QUSER-INV-3 | Un'attività è dell'utente solo se `causer_id` e `causer_type` coincidono entrambi. Attività con solo `causer_id` (fallback su `Auth::id()`, vedi `log-activity-action.md`) sono escluse. | — (non dimostrato) |

### Effetti collaterali

Sola lettura.

### Errori

- `InvalidArgumentException` (INV-1, INV-2).

### Non fa

- Non filtra per tipo evento.
- INV-3 è una conseguenza da segnalare: un'attività scritta con l'utente autenticato ma senza `$user` esplicito non appare qui.
