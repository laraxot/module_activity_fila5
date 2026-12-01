---
title: "ADR del modulo Activity"
type: index
module: Activity
status: active
created: 2026-11-18
updated: 2026-11-24
qmd: "Activity adr architecture decision records madr formato"
---

# ADR del modulo Activity

Un ADR registra una scelta difficile da invertire, sorprendente o frutto di un trade-off reale, e il suo perche'.
Non e' un diario ne' una spiegazione retroattiva: se la decisione non e' dimostrabile dal codice o da una story/doc del repo, non si scrive.
Il nome del file e' l'argomento in kebab-case, senza date (la data sta nella frontmatter).

## Formato (MADR breve)

Frontmatter: `title`, `type: decision`, `status` (`proposed` | `accepted` | `superseded` | `deprecated`), `created`, `updated`, `decision-makers`, `module`, `qmd`.

Sezioni obbligatorie, in quest'ordine:

```markdown
## Contesto
## Driver della decisione
## Alternative scartate
## Decisione
## Conseguenze
## Conferma
```

Template condiviso: `laravel/Modules/Xot/docs/adr/0000-template.md`. Guard: `Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.
Chi cambia una decisione scrive un nuovo ADR e segna il precedente `superseded by <file>`.

## ADR presenti

- [activity-audit-is-append-oriented](0001-activity-audit-is-append-oriented.md)

<<<<<<< .merge_file_VLovpa
<<<<<<< .merge_file_1p86Bl
Elenco con stato: [INDEX.md](INDEX.md).
=======
Elenco con stato: [index-2.md](index-2.md).
=======
=======
>>>>>>> .merge_file_sdNCPs
=======
>>>>>>> .merge_file_FdGNGw
=======
>>>>>>> .merge_file_2t9laO
<<<<<<< HEAD
>>>>>>> .merge_file_nNT21c
=======
Elenco con stato: [INDEX.md](index.md).
>>>>>>> .merge_file_jZiaU4
Il **perché** delle scelte di questo pacchetto: una decisione per file, con le alternative scartate. Oggi spiegano due
forme di Activity che sembrano eccessive: i modelli su una connessione dedicata (`activity`) invece della default, e il
visualizzatore dei log che fa passare ogni percorso scelto dall'utente da un solo risolutore.

Leggili prima di: cambiare `$connection` di un modello del modulo o la configurazione `activitylog`, aggiungere un modo di
leggere o scaricare file da `storage/logs`, o toccare i permessi del visualizzatore.

## Formato

Una decisione per file; il nome del file è l'argomento, senza date né numeri (la data sta nella frontmatter). Cinque
sezioni, `type: decision`; regole complete in
[action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md).

```markdown
---
title: "ADR — <decisione in una riga>"
type: decision
status: accepted | superseded | deprecated
created: AAAA-MM-GG
updated: AAAA-MM-GG
issues: []
---

# ADR: <decisione>

## Contesto
Fatti e vincoli che hanno reso necessaria la scelta (misure, norme, policy, incidenti).

## Decisione
Cosa si fa, in concreto, e dove sta nel codice.

## Alternative scartate
Ogni alternativa seria, con il motivo per cui non è stata scelta.

## Conseguenze
Pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.
```

## Indice

- [I modelli di Activity usano la connessione 'activity'](0002-activity-models-on-dedicated-connection.md) — log separabile in un altro database e rollback dei test coerente; debito: Spatie scrive sulla default.
- [Visualizzatore dei log: un solo risolutore di percorsi](0003-log-viewer-single-path-resolver.md) — `realpath` e solo `.log` dentro `storage/logs`, una regola di accesso, download a blocchi.
