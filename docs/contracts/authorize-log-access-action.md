---
<<<<<<< HEAD
title: "Contratto — AuthorizeLogAccessAction"
type: contract
action: "Modules\Activity\Actions\Log\AuthorizeLogAccessAction"
tags: [contract, action, log-viewer, authorization]
created: 2026-11-24
updated: 2026-11-24
related:
  - ../adr/log-viewer-single-path-resolver.md
=======
title: "Contratto: AuthorizeLogAccessAction"
type: contract
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\AuthorizeLogAccessAction"
qmd: "contract AuthorizeLogAccessAction activity log viewer permesso log.viewAny super-admin"
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
>>>>>>> laraxot/dev
  - ../../app/Actions/Log/AuthorizeLogAccessAction.php
  - ../../app/Filament/Pages/LogViewer.php
  - ../../tests/Unit/Actions/Log/AuthorizeLogAccessActionTest.php
---

# AuthorizeLogAccessAction

<<<<<<< HEAD
Chi può consultare e scaricare i file di log dal pannello. Una sola regola per la pagina (`LogViewer::canAccess()`) e
per il download. Sorgente: `app/Actions/Log/AuthorizeLogAccessAction.php`.

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/Log/AuthorizeLogAccessActionTest.php`.

## Input

- `?Authenticatable $user`: l'utente autenticato del pannello (`Filament::auth()->user()`).

## Output

- `bool`: `true` solo se l'accesso è consentito.
=======
Chi puo' consultare e scaricare i file di log. Regola unica usata da `LogViewer::canAccess()`, dall'azione di download della pagina e dalla pagina Folio `pages/api/log-download`.

## Input

- `?Authenticatable $user`.

## Output

- `bool`: `true` se l'utente ha il ruolo `super-admin` o il permesso `log.viewAny`.
>>>>>>> laraxot/dev

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
<<<<<<< HEAD
| ACTIVITY-LOGACCESS-INV-1 | Accesso solo al ruolo `super-admin` o a chi ha il permesso `log.viewAny`. | `ACTIVITY-LOGACCESS-INV-1` |
| ACTIVITY-LOGACCESS-INV-2 | Ospiti, utenti senza ruolo né permesso e utenti che non implementano `UserContract` sono respinti. | `ACTIVITY-LOGACCESS-INV-2` |
| ACTIVITY-LOGACCESS-INV-3 | Se il permesso `log.viewAny` non esiste ancora nel database, l'accesso è negato senza eccezione. | `ACTIVITY-LOGACCESS-INV-3` |

## Effetti collaterali

- Nessuno: legge ruoli e permessi (Spatie Permission).

## Errori

- `PermissionDoesNotExist` catturata e trasformata in `false`; nessun'altra eccezione attesa.

## Non fa

- Non crea il permesso `log.viewAny`: va creato e assegnato dall'amministrazione dei ruoli.
- Non usa una Policy Laravel: la pagina non ha un modello; chi aggiunge un'altra via ai log riusa questa Action.
- Non registra gli accessi ai log.
=======
| ACTIVITY-LOGACCESS-INV-1 | Accesso solo al ruolo `super-admin` o a chi ha il permesso `log.viewAny`. | ACTIVITY-LOGACCESS-INV-1 |
| ACTIVITY-LOGACCESS-INV-2 | Ospiti (`null`), utenti senza ruolo ne' permesso e utenti che non implementano `UserContract` sono respinti. | ACTIVITY-LOGACCESS-INV-2 |
| ACTIVITY-LOGACCESS-INV-3 | Se il permesso `log.viewAny` non esiste nel database l'accesso e' negato senza errore (`PermissionDoesNotExist` catturata). | ACTIVITY-LOGACCESS-INV-3 |

## Effetti collaterali

- Nessuno: legge ruoli e permessi tramite Spatie Permission.

## Errori

- Nessuno verso il chiamante: `PermissionDoesNotExist` diventa `false`; altre eccezioni si propagano.

## Non fa

- Non protegge il percorso dei file: lo fa [GetLogFilePathAction](get-log-file-path-action.md).
- Non crea il permesso mancante (va creato e assegnato dall'amministrazione dei ruoli) e non registra i tentativi negati.
- Non usa una Policy Laravel: la pagina non ha un modello.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Log/AuthorizeLogAccessAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
>>>>>>> laraxot/dev
