---
title: "Contratti del modulo Activity"
type: index
module: Activity
status: active
tags: [contracts, actions, interfaces, activity, audit, log-viewer]
created: 2026-11-18
updated: 2026-12-16
qmd: "activity contracts readme formato contratto di comportamento azioni invarianti marker contract docblock"
---

# Contratti del modulo Activity

Un contratto descrive il comportamento promesso da una singola operazione pubblica con effetti collaterali, chiamate esterne o invarianti di dominio: cosa riceve, cosa restituisce, cosa garantisce, cosa tocca, quando fallisce e cosa **non** fa, senza trasformare ogni metodo interno in un contratto. La superficie del pacchetto sono le Action che scrivono dati, chiamano servizi esterni o hanno effetti collaterali, e le interfacce (`app/Contracts`). Regola e governance: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`.

Leggili prima di chiamare, modificare o imitare una di queste Action. Le invarianti con group si verificano con
`cd laravel && vendor/bin/pest Modules/Activity/tests --group=<ID>`; `—` è debito dichiarato.

## Formato

Le Action sono riunite in un file per dominio, `type: contract-group`, con una sezione per Action: nei metadati della sezione c'è `action: <FQCN>` e i sei titoli sono di terzo livello. Un contratto può anche restare da solo: nome in kebab-case della classe (`log-activity-action.md`), frontmatter con `type: contract` e `action: "Modules\\Activity\\Actions\\..."`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Gli invarianti hanno ID stabili `<SCOPE>-INV-<N>` (oggi con due sigle, `ACT-…` e `ACTIVITY-…`: non si rinominano, gli ID sono già citati nei test) e il test Pest che li verifica usa lo stesso ID come `->group('<ID>')`. Il docblock dell'Action rimanda al file con `@contract docs/contracts/<file>.md` (la riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare); chi cambia il comportamento aggiorna contratto, codice e test nello stesso commit. Il test `Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php` controlla che ogni file `type: contract` abbia le sei sezioni, un'`action:` esistente e il `@contract` nel docblock di quella classe.

## Quali Action hanno un file

Ogni Action del modulo che scrive il registro, legge i file di log o ha invarianti di dominio ha una sezione propria:
l'inventario completo è in [index.md](index.md). Se una Action
acquisisce effetti collaterali rilevanti (dati personali, servizi esterni), si aggiunge una sezione qui e si aggiorna
il docblock con `@contract docs/contracts/<file>.md`. Template minimo, `type: contract` con `action: <FQCN>` e le
sei sezioni: [_template.md](_template.md). Le decisioni dietro i contratti stanno negli [ADR](../adr/README.md).

## File per dominio

- [Contratti: log](log.md): 11 contratti
- [Contratti: operazioni generali](operazioni-generali.md): 12 contratti
- [Contratti: query](query.md): 6 contratti
- [Contratti: schema](schema.md): 2 contratti

## Contratti

- [activity-logger](operazioni-generali.md#activity-logger-6c3ff51c92) — Facciata di scrittura e lettura del log attività: registra eventi generici e del modello e offre le query e la pulizia.
- [activity-maintenance-action](operazioni-generali.md#activity-maintenance-action-c7517d3673) — Cancella le attivita' piu' vecchie di N giorni, a blocchi.
- [apply-activity-config-action](operazioni-generali.md#apply-activity-config-action-1653271170) — Copia nella configurazione runtime `activitylog.*` le impostazioni salvate dal tenant.
- [authorize-log-access-action](log.md#authorize-log-access-action-ec712946c2) — Chi puo' consultare e scaricare i file di log.
- [build-log-file-tree-action](log.md#build-log-file-tree-action-b6d8ccfa79) — Trasforma l'elenco piatto dei file di log in un albero di cartelle per la pagina Log.
- [build-log-viewer-state-action](log.md#build-log-viewer-state-action-01f3d1806b) — Compone lo stato completo della pagina Log per un render: elenco e albero dei file e, per il file scelto, le voci della coda filtrate.
- [check-activity-log-writable-action](schema.md#check-activity-log-writable-action-dd1ec77347) — Dice se la tabella del log attività esiste ed è nello schema atteso (colonna `attribute_changes`).
- [download-log-file-action](log.md#download-log-file-action-8b5cd0da3f) — Risposta HTTP di download per un file di log scelto dall'utente.
- [filter-log-entries-action](log.md#filter-log-entries-action-8f2cce8fba) — Filtra le voci di un log per livello e testo e le restituisce dalla più recente alla più vecchia, con un tetto.
- [get-activities-by-type-action](query.md#get-activities-by-type-action-97c0a3c9fc) — Restituisce le attività recenti con un dato `event`, con causer e soggetto caricati.
- [get-activity-statistics-action](query.md#get-activity-statistics-action-30cf315dca) — Statistiche del log attività (totale, per tipo, oggi, settimana, mese) per la dashboard, con cache di 5 minuti per utente.
- [get-log-directory-action](log.md#get-log-directory-action-6002064279) — Restituisce il percorso reale della cartella dei log, `storage/logs` salvo indicazione diversa.
- [get-log-file-path-action](log.md#get-log-file-path-action-cedf39dea0) — Punto in cui il file scelto dall'utente diventa un percorso su disco, sempre dentro la cartella dei log (`ACTIVITY-LOGFILE-INV-1`…`5`); la usano `BuildLogViewerStateAction`, `DownloadLogFileAction` e la pagina `LogViewer` (verificato il 2026-12-16, dopo il merge del sync).
- [get-model-activities-action](query.md#get-model-activities-action-2ed580aa9f) — Restituisce le attività recenti il cui soggetto è un dato modello Eloquent.
- [get-recent-activities-action](query.md#get-recent-activities-action-73aaeb33a9) — Restituisce le ultime attività registrate, senza filtri.
- [get-subject-activity-log-action](query.md#get-subject-activity-log-action-0dd7b1dae6) — Restituisce il log di un soggetto identificato da classe e id, come array, senza bisogno di un'istanza del modello.
- [get-user-activities-action](query.md#get-user-activities-action-56dfc110a1) — Restituisce le attività causate da un utente.
- [is-activity-log-schema-writable-action](schema.md#is-activity-log-schema-writable-action-54979a395a) — Verifica che la tabella `activity_log` esista e abbia la colonna `attribute_changes`, richiesta da Spatie activitylog v4+.
- [list-log-files-action](log.md#list-log-files-action-2cd9c2aeb4) — Elenca in modo ricorsivo i file `*.log` sotto la cartella dei log, dal più recente al più vecchio.
- [log-activity-action](operazioni-generali.md#log-activity-action-09609e9fdc) — Scrive una riga in `activity_log` (modello `Modules\Activity\Models\Activity`, connessione `activity`).
- [log-model-created-action](operazioni-generali.md#log-model-created-action-5bb32697e1) — Registra l'evento `created` di un modello Eloquent con i suoi attributi.
- [log-model-deleted-action](operazioni-generali.md#log-model-deleted-action-6d65b26272) — Registra l'evento `deleted` di un modello Eloquent con i suoi attributi.
- [log-model-updated-action](operazioni-generali.md#log-model-updated-action-1fff213f69) — Registra l'evento `updated` di un modello Eloquent con valori precedenti, nuovi e modificati.
- [log-user-login-action](operazioni-generali.md#log-user-login-action-39759707ec) — Registra il login di un utente.
- [log-user-logout-action](operazioni-generali.md#log-user-logout-action-70831ff48a) — Registra il logout di un utente.
- [parse-log-entries-action](log.md#parse-log-entries-action-82a95eccb5) — Divide il testo di un log nel formato Monolog di Laravel in voci.
- [read-log-tail-action](log.md#read-log-tail-action-4c550f45c0) — Legge solo gli ultimi N byte di un file di log, senza caricarlo intero in memoria.
- [record-subject-activity-action](operazioni-generali.md#record-subject-activity-action-201bf29d9d) — Registra un evento su un soggetto identificato da classe e id, senza bisogno di un'istanza del modello.
- [redact-model-attributes-action](operazioni-generali.md#redact-model-attributes-action-6f8cacdd1c) — Rimuove dagli attributi di un modello le chiavi sensibili prima della persistenza nel log attività.
- [restore-activity-action](operazioni-generali.md#restore-activity-action-259c5df6f3) — Riporta un record ai valori che aveva prima di una modifica, presi dalle `properties.old` di un'attivita'.

## Stato di copertura

Contratti: 30 (uno per Action in `app/Actions`, tutte con `@contract` nel docblock). Invarianti: 96, dimostrate da un test `->group('<ID>')`: 51 (conteggio del 2026-11-26 con `rg "group\(" tests`). Le altre portano «— (non dimostrato)» nella colonna Group. Il contratto vivo del percorso log è solo [get-log-file-path-action.md](log.md#get-log-file-path-action-cedf39dea0) (2026-12-22).

## Backlog contract

Nessuna Action di `app/Actions` è senza contratto. Fuori dalla regola (non sono Action) ma scrivono righe di `activity_log`; candidate a contratto se si decide di estenderlo oltre le Action:

- `app/Adapters/ActivityLogger.php` e `app/Adapters/ActivityRecorder.php`: facciate che delegano alle Action `LogModel*`, `LogUser*`, `RecordSubjectActivityAction` (scrittura di righe di audit).
- `app/Listeners/LoginListener.php` e `app/Listeners/LogoutListener.php`: scrivono le attività di accesso; `LogoutListener` fa un `save()` su un `Activity` appena creato (`LogoutListener.php:64`, vedi ADR 0001).

## Backlog test

Invarianti senza test con group (da scrivere o da annotare quando un test esistente le prova davvero). Dopo l'ID, la nota del contratto precedente sul test più vicino, dove c'era:

- `ACT-LOGGER-INV-3` (activity-logger)
- `ACT-LOGGER-INV-4` (activity-logger) — `ActivityLoggerTest.php` (~riga 174)
- `ACT-LOGGER-INV-5` (activity-logger) — `ActivityLoggerTest.php` (~righe 179, 190)
- `ACT-LOGGER-INV-6` (activity-logger)
- `ACT-CLEAN-INV-1` (activity-maintenance-action)
- `ACT-CLEAN-INV-2` (activity-maintenance-action)
- `ACT-CFG-INV-1` (apply-activity-config-action)
- `ACT-CFG-INV-2` (apply-activity-config-action) — `ActivityConfigDataTest.php` (chiamate a `execute()`, non verificate riga per riga)
- `ACT-SCHEMA-CHK-INV-1` (check-activity-log-writable-action)
- `ACT-SCHEMA-CHK-INV-2` (check-activity-log-writable-action)
- `ACT-SCHEMA-CHK-INV-3` (check-activity-log-writable-action)
- `ACT-QTYPE-INV-1` (get-activities-by-type-action)
- `ACT-QTYPE-INV-2` (get-activities-by-type-action)
- `ACT-QTYPE-INV-3` (get-activities-by-type-action) — `CoverageHundredActionsTest.php` (percorso positivo, non verificato riga per riga)
- `ACT-QSTATS-INV-1` (get-activity-statistics-action)
- `ACT-QSTATS-INV-2` (get-activity-statistics-action)
- `ACT-QSTATS-INV-3` (get-activity-statistics-action) — `AdapterActivityLoggerDelegationTest.php` (verifica la chiave `total`)
- `ACT-QSTATS-INV-4` (get-activity-statistics-action)
- `ACT-QMODEL-INV-1` (get-model-activities-action) — `CoverageHundredActionsTest.php` (percorso positivo, non verificato riga per riga)
- `ACT-QRECENT-INV-1` (get-recent-activities-action)
- `ACT-QRECENT-INV-2` (get-recent-activities-action) — `QueryAndValidationTest.php` (richiama l'Action, non verificato)
- `ACT-QSUBJECT-INV-1` (get-subject-activity-log-action) — `CoverageHundredActionsTest.php`, `QueryAndValidationTest.php`, `AdapterActivityRecorderTest.php` (percorsi, non verificati riga per riga)
- `ACT-QSUBJECT-INV-2` (get-subject-activity-log-action)
- `ACT-QUSER-INV-1` (get-user-activities-action)
- `ACT-QUSER-INV-2` (get-user-activities-action)
- `ACT-QUSER-INV-3` (get-user-activities-action)
- `ACT-SCHEMA-IS-INV-2` (is-activity-log-schema-writable-action)
- `ACT-SCHEMA-IS-INV-3` (is-activity-log-schema-writable-action)
- `ACTIVITY-LOG-INV-3` (log-activity-action)
- `ACTIVITY-LOG-INV-4` (log-activity-action)
- `ACT-MCREATE-INV-1` (log-model-created-action)
- `ACT-MCREATE-INV-2` (log-model-created-action) — `CoverageHundredActionsTest.php` (~riga 177, `event = 'created'`)
- `ACT-MCREATE-INV-3` (log-model-created-action)
- `ACT-MDELETE-INV-1` (log-model-deleted-action)
- `ACT-MDELETE-INV-2` (log-model-deleted-action) — `ActivityActionsUnitTest.php`, `CoverageHundredActionsTest.php` (percorso, non verificato nel dettaglio)
- `ACT-MDELETE-INV-3` (log-model-deleted-action)
- `ACTIVITY-MODEL-LOG-INV-2` (log-model-updated-action) — `LogModelUpdatedActionTest.php`, senza group
- `ACTIVITY-MODEL-LOG-INV-3` (log-model-updated-action)
- `ACT-LOGIN-INV-1` (log-user-login-action) — `ActivityActionsUnitTest.php`, `LogActionsTest.php` (percorsi, non verificati nel dettaglio)
- `ACT-LOGIN-INV-2` (log-user-login-action)
- `ACT-LOGOUT-INV-1` (log-user-logout-action) — `LogUserLogoutActionTest.php`, `ActivityActionsUnitTest.php` (percorsi, non verificati nel dettaglio)
- `ACT-LOGOUT-INV-2` (log-user-logout-action)
- `ACT-RECSUBJ-INV-1` (record-subject-activity-action) — `CoverageHundredActionsTest.php`, `QueryAndValidationTest.php`, `AdapterActivityRecorderTest.php` (percorsi, non verificati nel dettaglio)
- `ACT-RECSUBJ-INV-2` (record-subject-activity-action)
- `ACT-REDACT-INV-2` (redact-model-attributes-action)

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Activity** (repository Git `module_activity_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](../adr/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.
