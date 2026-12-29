---
title: "Contratti: schema — modulo Activity"
type: contract-group
module: Activity
owner: Activity
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Activity Contratti: schema contratto invarianti"
---

# Contratti: schema

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [CheckActivityLogWritableAction](#check-activity-log-writable-action-dd1ec77347) · `contracts/check-activity-log-writable-action.md` · stato accepted
- [IsActivityLogSchemaWritableAction](#is-activity-log-schema-writable-action-54979a395a) · `contracts/is-activity-log-schema-writable-action.md` · stato accepted

<a id="check-activity-log-writable-action-dd1ec77347"></a>

## CheckActivityLogWritableAction

Fonte `contracts/check-activity-log-writable-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — CheckActivityLogWritableAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Schema\\CheckActivityLogWritableAction"
qmd: "contract CheckActivityLogWritableAction activity log tabella scrivibile colonna attribute_changes connessione schema ACT-SCHEMA-CHK"
~~~

</details>

Dice se la tabella del log attività esiste ed è nello schema atteso (colonna `attribute_changes`). Logica uguale a `IsActivityLogSchemaWritableAction`, con risoluzione di connessione e tabella in metodi separati.

### Input

- Nessuno. Legge `activitylog.enabled`, `activitylog.database_connection`, `activitylog.table_name`, `database.default`.

### Output

- `bool`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-SCHEMA-CHK-INV-1 | Con `activitylog.enabled` falso restituisce `false` senza interrogare lo schema. | — (non dimostrato) |
| ACT-SCHEMA-CHK-INV-2 | Restituisce `true` solo se la tabella esiste e ha la colonna `attribute_changes`, sulla connessione risolta. | — (non dimostrato) |
| ACT-SCHEMA-CHK-INV-3 | Connessione vuota o non stringa: si usa `database.default`, o `mysql`. Tabella vuota: `activity_log`. | — (non dimostrato) |

### Effetti collaterali

Sola lettura dello schema (`hasTable`, `hasColumn`). Nessuna scrittura.

### Errori

- Nessuno dichiarato; errori di connessione si propagano.

### Non fa

- Nessun chiamante di produzione trovato: il lavoro è svolto da `IsActivityLogSchemaWritableAction`. Candidato alla rimozione o al consolidamento (vedi report).

<a id="is-activity-log-schema-writable-action-54979a395a"></a>

## IsActivityLogSchemaWritableAction

Fonte `contracts/is-activity-log-schema-writable-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — IsActivityLogSchemaWritableAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Schema\\IsActivityLogSchemaWritableAction"
qmd: "contract IsActivityLogSchemaWritableAction activity log schema scrivibile attribute_changes Spatie v4 registrazione utente ACT-SCHEMA-IS"
~~~

</details>

Verifica che la tabella `activity_log` esista e abbia la colonna `attribute_changes`, richiesta da Spatie activitylog v4+. Usata dalla registrazione utente per decidere se scrivere il log.

### Input

- Nessuno. Legge `activitylog.enabled`, `activitylog.database_connection`, `activitylog.table_name`, `database.default`.

### Output

- `bool`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-SCHEMA-IS-INV-1 | Con `activitylog.enabled` falso restituisce `false` senza interrogare lo schema. Limite noto: il test asserisce `false`; che lo schema non sia interrogato non è asserito. | ACT-SCHEMA-IS-INV-1 |
| ACT-SCHEMA-IS-INV-2 | `true` solo se la tabella esiste e ha `attribute_changes` sulla connessione risolta. | — (non dimostrato) |
| ACT-SCHEMA-IS-INV-3 | Connessione vuota o non stringa: `database.default`, o `mysql`. Tabella vuota: `activity_log`. | — (non dimostrato) |

### Effetti collaterali

Sola lettura dello schema. Nessuna scrittura.

### Errori

- Nessuno dichiarato; errori di connessione si propagano.

### Non fa

- Non crea né migra la tabella.
- Duplica la logica di `CheckActivityLogWritableAction` (vedi report).
