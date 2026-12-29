---
title: "Contratti: log — modulo Activity"
type: contract-group
module: Activity
owner: Activity
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Activity Contratti: log contratto invarianti"
---

# Contratti: log

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [AuthorizeLogAccessAction](#authorize-log-access-action-ec712946c2) · `contracts/authorize-log-access-action.md` · stato accepted
- [BuildLogFileTreeAction](#build-log-file-tree-action-b6d8ccfa79) · `contracts/build-log-file-tree-action.md` · stato accepted
- [BuildLogViewerStateAction](#build-log-viewer-state-action-01f3d1806b) · `contracts/build-log-viewer-state-action.md` · stato accepted
- [DownloadLogFileAction](#download-log-file-action-8b5cd0da3f) · `contracts/download-log-file-action.md` · stato accepted
- [FilterLogEntriesAction](#filter-log-entries-action-8f2cce8fba) · `contracts/filter-log-entries-action.md` · stato accepted
- [GetLogDirectoryAction](#get-log-directory-action-6002064279) · `contracts/get-log-directory-action.md` · stato accepted
- [GetLogFilePathAction](#get-log-file-path-action-cedf39dea0) · `contracts/get-log-file-path-action.md` · stato accepted
- [ListLogFilesAction](#list-log-files-action-2cd9c2aeb4) · `contracts/list-log-files-action.md` · stato accepted
- [MaskLogPiiAction](#mask-log-pii-action-62d96ee2f0) · `contracts/mask-log-pii-action.md` · stato accepted
- [ParseLogEntriesAction](#parse-log-entries-action-82a95eccb5) · `contracts/parse-log-entries-action.md` · stato accepted
- [ReadLogTailAction](#read-log-tail-action-4c550f45c0) · `contracts/read-log-tail-action.md` · stato accepted

<a id="authorize-log-access-action-ec712946c2"></a>

## AuthorizeLogAccessAction

Fonte `contracts/authorize-log-access-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto: AuthorizeLogAccessAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-12-15
action: "Modules\\Activity\\Actions\\Log\\AuthorizeLogAccessAction"
qmd: "contract AuthorizeLogAccessAction activity log viewer permesso log.viewAny super-admin"
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
  - ../../app/Actions/Log/AuthorizeLogAccessAction.php
  - ../../app/Filament/Pages/LogViewer.php
  - ../../tests/Unit/Actions/Log/AuthorizeLogAccessActionTest.php
~~~

</details>

Chi puo' consultare e scaricare i file di log. Regola unica usata da `LogViewer::canAccess()` e dalla pagina Folio `pages/api/log-download` (`GET /api/log-download`), che è l'ingresso del file intero. Il bottone download della pagina è il link a quella GET.

### Input

- `?Authenticatable $user`.

### Output

- `bool`: `true` se l'utente ha il ruolo `super-admin`; il permesso `log.viewAny` basta solo con `activity.log_viewer.access = super_admin_or_permission` (decisione D12, #49; default `super_admin_only`, valore ignoto = default stretto).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOGACCESS-INV-1 | Accesso al ruolo `super-admin`; `log.viewAny` solo in modo esplicito `super_admin_or_permission` (D12). | ACTIVITY-LOGACCESS-INV-1 |
| ACTIVITY-LOGACCESS-INV-2 | Ospiti (`null`), utenti senza ruolo ne' permesso e utenti che non implementano `UserContract` sono respinti. | ACTIVITY-LOGACCESS-INV-2 |
| ACTIVITY-LOGACCESS-INV-3 | Se il permesso `log.viewAny` non esiste nel database l'accesso e' negato senza errore (`PermissionDoesNotExist` catturata). | ACTIVITY-LOGACCESS-INV-3 |

### Effetti collaterali

- Nessuno: legge ruoli e permessi tramite Spatie Permission.

### Errori

- Nessuno verso il chiamante: `PermissionDoesNotExist` diventa `false`; altre eccezioni si propagano.

### Non fa

- Non protegge il percorso dei file: lo fa [GetLogFilePathAction](#get-log-file-path-action-cedf39dea0).
- Non crea il permesso mancante (va creato e assegnato dall'amministrazione dei ruoli) e non registra i tentativi negati.
- Non usa una Policy Laravel: la pagina non ha un modello.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Log/AuthorizeLogAccessAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

<a id="build-log-file-tree-action-b6d8ccfa79"></a>

## BuildLogFileTreeAction

Fonte `contracts/build-log-file-tree-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — BuildLogFileTreeAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\BuildLogFileTreeAction"
qmd: "contract BuildLogFileTreeAction activity log albero cartelle file ordinamento naturale ACT-LOGTREE"
~~~

</details>

Trasforma l'elenco piatto dei file di log in un albero di cartelle per la pagina Log. Funzione pura.

### Input

- `list<LogFileData> $files`: file prodotti da `ListLogFilesAction`, con `path` relativo a `storage/logs` e separatori `/`.

### Output

- `LogTreeData`: nodo radice (`name=''`, `path=''`) con `count`, `folders` (sottonodi ricorsivi) e `files` (file diretti).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGTREE-INV-1 | Ogni file compare solo nel nodo della sua cartella: i file diretti in `files`, gli altri nel sottoalbero. | ACT-LOGTREE-INV-1 |
| ACT-LOGTREE-INV-2 | Le cartelle sono in ordine naturale senza distinguere maiuscole (`9` prima di `10`, `252` prima di `1000`). Limite noto: che il confronto ignori le maiuscole non è asserito da nessun test. | ACT-LOGTREE-INV-2 |
| ACT-LOGTREE-INV-3 | I file di ogni cartella sono dal più recente al più vecchio (`modifiedAt` decrescente, poi nome). Limite noto: l'ordine per nome a parità di data non è asserito da nessun test. | ACT-LOGTREE-INV-3 |
| ACT-LOGTREE-INV-4 | `count` di un nodo = numero di file della cartella, sottocartelle incluse. | ACT-LOGTREE-INV-4 |
| ACT-LOGTREE-INV-5 | Il prefisso del percorso termina con `/`: la cartella `a` non cattura i file di `ab`. | ACT-LOGTREE-INV-5 |

### Effetti collaterali

Nessuno. Non legge il disco, non scrive, non dispatcha eventi.

### Errori

- Nessuno. Input vuoto produce una radice con `count=0`.

### Non fa

- Non filtra e non limita i file: il limite è di `ListLogFilesAction`.
- Non verifica che i percorsi esistano.

<a id="build-log-viewer-state-action-01f3d1806b"></a>

## BuildLogViewerStateAction

Fonte `contracts/build-log-viewer-state-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — BuildLogViewerStateAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\BuildLogViewerStateAction"
qmd: "contract BuildLogViewerStateAction activity log viewer stato pagina finestra lettura livello ricerca errore generico ACT-LOGSTATE"
~~~

</details>

Compone lo stato completo della pagina Log per un render: elenco e albero dei file e, per il file scelto, le voci della coda filtrate. Non sostituisce l'autorizzazione, che resta al chiamante.

### Input

- `string $file`: percorso relativo a `storage/logs` del file scelto; `''` se nessuno.
- `string $level = ''`: livello da filtrare; se non è un `LogLevelEnum` valido diventa `''` (nessun filtro).
- `string $search = ''`: testo cercato nel corpo delle voci.
- `string $window = '256'`: finestra di lettura in KB, come stringa; se non è in `WINDOW_OPTIONS_KB` diventa 256 KB.

### Output

- `LogViewerStateData`: `files`, `tree`, `levels`, `windows`, `entries` (massimo 200), `total`, `tail` (`LogTailData|null`), `modifiedAt` (int|null), `error` (string|null), `piiMasked` (bool).
- Le `entries` sono mascherate PII/segreti ([mask-log-pii-action.md](#mask-log-pii-action-62d96ee2f0)) prima di filtro e ricerca, salvo disattivazione esplicita: la ricerca sul valore grezzo non conferma la sua presenza.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGSTATE-INV-1 | Senza file scelto non si legge nessun file: `entries=[]`, `total=0`, `tail=null`, `modifiedAt=null`, `error=null`. L'elenco e l'albero sono comunque costruiti. Limite noto: `total=0` e `modifiedAt=null` vengono dal codice; il test non li asserisce. | ACT-LOGSTATE-INV-1 |
| ACT-LOGSTATE-INV-2 | File non valido, non leggibile, fuori da `storage/logs` o con errore Safe: nessuna eccezione verso il chiamante; `error` è il messaggio tradotto `activity::log_viewer.messages.file_unavailable` (null se la traduzione non è una stringa); `entries` vuote, `modifiedAt=null`. Limite noto: il test asserisce errore valorizzato, nessuna voce, `tail=null` e messaggio senza il percorso richiesto; non asserisce il testo tradotto né `modifiedAt=null`. | ACT-LOGSTATE-INV-2 |
| ACT-LOGSTATE-INV-3 | Una finestra non ammessa usa 256 KB senza fallire. Limite noto: il test prova solo che non fallisce; il valore 256 non è asserito. | ACT-LOGSTATE-INV-3 |
| ACT-LOGSTATE-INV-4 | Un livello non ammesso equivale a nessun filtro sul livello. | ACT-LOGSTATE-INV-4 |
| ACT-LOGSTATE-INV-5 | Il file scelto è letto con `ReadLogTailAction` e filtrato con `FilterLogEntriesAction`; `modifiedAt` viene da `filemtime`. Limite noto: il test asserisce voci dalla più recente, `total`, `tail` e `modifiedAt` positivo; l'uso delle due Action non è asserito. | ACT-LOGSTATE-INV-5 |

### Effetti collaterali

- Lettura del disco: elenco di `storage/logs` (ricorsivo), coda del file scelto, `filemtime`.
- Nessuna scrittura, nessun evento, nessuna coda, nessun servizio esterno.
- Risolve le dipendenze con `app()` (service locator), non per iniezione.

### Errori

- Non propaga `InvalidLogFileException`, `RuntimeException` né `SafeExceptionInterface`: le converte nel messaggio generico di INV-2.
- Altre eccezioni non previste si propagano (non verificato nel dettaglio).

### Non fa

- Non verifica l'autorizzazione: la pagina usa `AuthorizeLogAccessAction`.
- Non mostra il messaggio originale dell'eccezione, che contiene il percorso richiesto.
- Non cerca oltre la finestra letta (massimo 4 MiB, vedi `ReadLogTailAction`).

<a id="download-log-file-action-8b5cd0da3f"></a>

## DownloadLogFileAction

Fonte `contracts/download-log-file-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — DownloadLogFileAction"
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-12-16
action: "Modules\Activity\Actions\Log\DownloadLogFileAction"
tags: [contract, action, log-viewer, download, filesystem]
qmd: "contract DownloadLogFileAction activity log download file BinaryFileResponse streaming storage logs folio /api/log-download"
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
  - get-log-file-path-action.md
  - authorize-log-access-action.md
  - ../../app/Actions/Log/DownloadLogFileAction.php
  - ../../app/Filament/Pages/LogViewer.php
  - ../../resources/views/pages/api/log-download.blade.php
  - ../../tests/Unit/Actions/Log/DownloadLogFileActionTest.php
  - ../../tests/Feature/Filament/LogViewerPageTest.php
  - ../../tests/Feature/Filament/LogDownloadPageTest.php
~~~

</details>

Risposta HTTP del file di log intero. La chiama solo la pagina Folio [log-download.blade.php](../../resources/views/pages/api/log-download.blade.php): `GET /api/log-download?file=` con `file` percorso relativo a `storage/logs`. Il bottone download di [LogViewer](../../app/Filament/Pages/LogViewer.php) è il link a quella GET (`file` = percorso tenuto dalla pagina) e resta disabilitato se il percorso è vuoto. Il percorso passa da `GetLogFilePathAction`.

Il mount è quello già usato dalle pagine `pages/api` dei moduli: Cms `FolioVoltServiceProvider` monta la cartella su `/api` con il middleware `web`. `ActivityServiceProvider` non chiama `Folio::path`.

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/Log/DownloadLogFileActionTest.php Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php Modules/Activity/tests/Feature/Filament/LogDownloadPageTest.php`.

### Input

- `string $file`: percorso relativo alla cartella dei log (`storage/logs`), come lo tiene la pagina.

### Output

- Nome file = percorso relativo con `/` sostituito da `_` (`reports/252/daily.log` diventa `reports_252_daily.log`), `Content-Type: text/plain; charset=UTF-8`.
- Con mascheramento PII attivo (difetto fail-closed, `activity.log_viewer.mask_pii`, vedi [mask-log-pii-action.md](#mask-log-pii-action-62d96ee2f0)): `StreamedResponse` con contenuto mascherato riga per riga, mai il file grezzo.
- Solo con mascheramento esplicitamente disattivato: `BinaryFileResponse` grezza.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOGDOWNLOAD-INV-1 | Di difetto il download e' mascherato PII in streaming (`StreamedResponse`, riga per riga), `text/plain`, nome senza barre; il grezzo `BinaryFileResponse` esce solo con mascheramento esplicitamente disattivato. | ACTIVITY-LOGDOWNLOAD-INV-1 |
| ACTIVITY-LOGDOWNLOAD-INV-2 | Il percorso passa da `GetLogFilePathAction`: file fuori dalla cartella dei log, inesistenti, non `.log`, vuoti o assoluti sono rifiutati con `InvalidLogFileException`. | ACTIVITY-LOGDOWNLOAD-INV-2 |

### Effetti collaterali

- Nessuna scrittura. Il file viene letto quando la risposta e' inviata, non in questa Action.

### Errori

- `InvalidLogFileException`, propagata da `GetLogFilePathAction` e non catturata: la pagina Folio risponde 404.

### Non fa

- Non verifica l'autorizzazione: la verifica la pagina Folio con [AuthorizeLogAccessAction](#authorize-log-access-action-ec712946c2) (403). `LogViewer::canAccess()` usa la stessa Action per mostrare la pagina.
- Non passa da Livewire `SupportFileDownloads`: quel tratto fa `sendContent` e `base64_encode` dell'intero file. Il bottone della pagina è un URL, e il file esce da questa Action come `BinaryFileResponse` sulla GET Folio.
- Non comprime e non taglia il file: il download e' sempre il file intero (la pagina ne mostra solo la coda), mascherato salvo disattivazione esplicita.
- Se il file sparisce tra la risoluzione e l'invio vale il comportamento di Symfony (non verificato).

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Log/DownloadLogFileAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

Terzo giro (#49): anche il nome del file scaricato e' mascherato (un percorso
con email o token non finisce nell'header `Content-Disposition`), i blocchi
PEM sono mascherati a stato riga per riga e una riga oltre 256 KiB esce come
`[masked-long-line]` scartando il resto fino al newline: memoria limitata e
mai grezzo, anche con una singola riga enorme.

<a id="filter-log-entries-action-8f2cce8fba"></a>

## FilterLogEntriesAction

Fonte `contracts/filter-log-entries-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — FilterLogEntriesAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\FilterLogEntriesAction"
qmd: "contract FilterLogEntriesAction activity log filtro livello ricerca testo voci piu recenti limite ACT-LOGFILTER"
~~~

</details>

Filtra le voci di un log per livello e testo e le restituisce dalla più recente alla più vecchia, con un tetto. Funzione pura.

### Input

- `list<LogEntryData> $entries`: voci in ordine di file (dalla più vecchia alla più recente).
- `string $level = ''`: livello, normalizzato in maiuscolo e `trim`; `''` non filtra.
- `string $search = ''`: testo, `trim`; cercato senza distinguere maiuscole nel corpo intero della voce.
- `int $limit = 200`: tetto di voci restituite; il valore effettivo è `max(1, $limit)`.

### Output

- `FilteredLogEntriesData`: `entries` (al massimo `limit`), `total` (voci corrispondenti prima del taglio).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGFILTER-INV-1 | Il livello è confronto esatto con `entry->level` dopo il maiuscolo; senza livello non c'è filtro. | ACT-LOGFILTER-INV-1 |
| ACT-LOGFILTER-INV-2 | Il testo è cercato nel corpo intero della voce, stack trace incluso, senza distinguere maiuscole. | ACT-LOGFILTER-INV-2 |
| ACT-LOGFILTER-INV-3 | Le voci sono restituite dalla più recente. | ACT-LOGFILTER-INV-3 |
| ACT-LOGFILTER-INV-4 | `total` conta tutte le voci corrispondenti; `entries` non supera il limite. | ACT-LOGFILTER-INV-4 |
| ACT-LOGFILTER-INV-5 | Livello e testo si combinano in AND. | ACT-LOGFILTER-INV-5 |

### Effetti collaterali

Nessuno.

### Errori

- Nessuno.

### Non fa

- Non pagina per offset: il limite è fisso per richiesta (commento `ponytail` nella classe).
- Non valida il livello: lo fa `BuildLogViewerStateAction`.
- Una voce senza livello (riga grezza) non corrisponde a nessun livello esplicito.

<a id="get-log-directory-action-6002064279"></a>

## GetLogDirectoryAction

Fonte `contracts/get-log-directory-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetLogDirectoryAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\GetLogDirectoryAction"
qmd: "contract GetLogDirectoryAction activity log cartella base storage logs realpath ACT-LOGDIR"
~~~

</details>

Restituisce il percorso reale della cartella dei log, `storage/logs` salvo indicazione diversa.

### Input

- `?string $directory = null`: cartella da risolvere; `null` usa `storage_path('logs')`.

### Output

- `string`: percorso reale (link simbolici risolti) della cartella.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGDIR-INV-1 | Il risultato è il percorso reale, con i link simbolici risolti. | ACT-LOGDIR-INV-1 |
| ACT-LOGDIR-INV-2 | Cartella inesistente o non directory: `InvalidLogFileException::baseDirectoryMissing`. | ACT-LOGDIR-INV-2 |

### Effetti collaterali

Nessuno. Non crea la cartella.

### Errori

- `InvalidLogFileException` se la cartella non esiste o `realpath` fallisce.

### Non fa

- Non verifica i permessi di lettura della cartella.

<a id="get-log-file-path-action-cedf39dea0"></a>

## GetLogFilePathAction

Fonte `contracts/get-log-file-path-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto: GetLogFilePathAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\GetLogFilePathAction"
qmd: "contract GetLogFilePathAction activity log viewer path traversal realpath estensione log ex ResolveLogFilePathAction"
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
  - authorize-log-access-action.md
  - ../../app/Actions/Log/GetLogFilePathAction.php
  - ../../tests/Unit/Actions/Log/GetLogFilePathActionTest.php
~~~

</details>

Unico punto in cui l'input dell'utente del visualizzatore di log (`LogViewer`) diventa un percorso su disco; lettura (`BuildLogViewerStateAction`) e download (`DownloadLogFileAction`) passano da qui. Si chiamava `ResolveLogFilePathAction`, rinominata per la regola "get, non resolve" (ADR Xot 0016). Perche' uno solo: [ADR 0003](../adr/0003-log-viewer-single-path-resolver.md).

### Input

- `string $relativePath`: percorso relativo scelto dall'utente.
- `?string $baseDirectory`: cartella dei log; se `null` e' `storage/logs` (`GetLogDirectoryAction`, che applica `realpath`).

### Output

- `ResolvedLogFileData(absolutePath, relativePath)`: percorso reale e percorso relativo normalizzato con `/`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOGFILE-INV-1 | Il file risolto sta dentro la cartella base (confronto con il separatore finale): `..` e percorsi assoluti che ne escono sono rifiutati, anche se puntano a un `.log` reale. | ACTIVITY-LOGFILE-INV-1 |
| ACTIVITY-LOGFILE-INV-2 | Solo estensione `.log`, controllata sull'input e sul file risolto (un link `x.log` verso un file non `.log` e' rifiutato); percorsi vuoti, con byte nullo o inesistenti sono rifiutati. | ACTIVITY-LOGFILE-INV-2 |
| ACTIVITY-LOGFILE-INV-3 | `realpath()` risolve i link simbolici: un link dentro la cartella che punta fuori e' rifiutato. | ACTIVITY-LOGFILE-INV-3 |
| ACTIVITY-LOGFILE-INV-4 | Un file valido, anche in sottocartelle, e' risolto con il suo percorso relativo normalizzato con `/`. | ACTIVITY-LOGFILE-INV-4 |
| ACTIVITY-LOGFILE-INV-5 | Cartella base mancante: errore esplicito (`baseDirectoryMissing`), non un percorso vuoto. | ACTIVITY-LOGFILE-INV-5 |

### Effetti collaterali

- Solo lettura del filesystem (`realpath`, `is_file`); non apre ne' legge il contenuto del file.

### Errori

- `InvalidLogFileException`: `invalidPath`, `notALogFile`, `notFound`, `outsideLogDirectory`, `baseDirectoryMissing`. I chiamanti mostrano un messaggio generico che non ripete il percorso.

### Non fa

- Non verifica i permessi: li verifica [AuthorizeLogAccessAction](#authorize-log-access-action-ec712946c2).
- Non legge il file (coda in `ReadLogTailAction`, download in `DownloadLogFileAction`) e non elenca i file (`ListLogFilesAction`).
- Non accetta altre estensioni (`.txt`, `.gz`): allargare la lista e' una decisione di sicurezza.
- Non limita la dimensione del file.

<a id="list-log-files-action-2cd9c2aeb4"></a>

## ListLogFilesAction

Fonte `contracts/list-log-files-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ListLogFilesAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\ListLogFilesAction"
qmd: "contract ListLogFilesAction activity log elenco file ricorsivo storage logs symlink limite 1000 ACT-LOGLIST"
~~~

</details>

Elenca in modo ricorsivo i file `*.log` sotto la cartella dei log, dal più recente al più vecchio.

### Input

- `?string $baseDirectory = null`: cartella da esplorare; `null` usa `storage/logs`.
- `int $limit = 1000`: numero massimo di file; il valore effettivo è `max(1, $limit)`.

### Output

- `list<LogFileData>`: `path` relativo con `/`, `name`, `directory`, `size`, `modifiedAt`; ordinati per `modifiedAt` decrescente, poi per `path`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGLIST-INV-1 | Solo file il cui nome corrisponde a `*.log`; file nascosti (dot) ignorati. | ACT-LOGLIST-INV-1 |
| ACT-LOGLIST-INV-2 | Un file il cui percorso reale (link risolti) non inizia con la cartella base è scartato. | ACT-LOGLIST-INV-2 |
| ACT-LOGLIST-INV-3 | Se la cartella base non esiste, l'Action restituisce `[]` senza eccezione. | ACT-LOGLIST-INV-3 |
| ACT-LOGLIST-INV-4 | Sono restituiti al massimo `limit` file. Limite noto: che il taglio tenga i più recenti non è asserito (il test del limite non fissa le date; l'ordine per data è provato a parte, senza limite). | ACT-LOGLIST-INV-4 |

### Effetti collaterali

- Lettura ricorsiva del filesystem. Nessuna scrittura.

### Errori

- Nessuno verso il chiamante: `InvalidLogFileException` diventa `[]`.

### Non fa

- Non filtra per nome o cartella e non pagina (commento `ponytail`).
- Un elenco vuoto non distingue "nessun log" da "cartella mancante".

<a id="mask-log-pii-action-62d96ee2f0"></a>

## MaskLogPiiAction

Fonte `contracts/mask-log-pii-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — MaskLogPiiAction"
module: Activity
owner: Activity
status: accepted
created: 2026-12-16
updated: 2026-12-16
action: "Modules\\Activity\\Actions\\Log\\MaskLogPiiAction"
tags: [contract, action, log-viewer, pii, privacy]
qmd: "contract MaskLogPiiAction activity log viewer mascheramento PII fail-closed email telefoni token issue 49"
related:
  - build-log-viewer-state-action.md
  - download-log-file-action.md
  - ../../app/Actions/Log/MaskLogPiiAction.php
  - ../../tests/Unit/Actions/Log/MaskLogPiiActionTest.php
~~~

</details>

Maschera dati personali e segreti nel testo dei log prima che esca dal server
(pagina LogViewer e download), issue laraxot/module_quaeris_fila5#49.

### Input

- `string $text` per `execute()`, `LogEntryData $entry` per `maskEntry()`.

### Output

- Il testo, o la voce, con i valori riconosciuti sostituiti da un segnaposto.

### Invarianti

Configurazione, con blocco in caso di dubbio:

- `activity.log_viewer.mask_pii`, env `ACTIVITY_LOG_MASK_PII`, difetto attivo.
- Solo un falso esplicito disattiva: `false`, `0`, `'false'`, `'0'`, `'no'`, `'off'`.
- Refuso, chiave assente, `null`, tipo inatteso: resta mascherato.
- Se una regex fallisce, l'intero testo diventa `[masked]`: mai il grezzo.

Che cosa viene mascherato:

Valori di `password`/`secret`/`token`/`api_key`/`authorization` (incluso
`Bearer`), email, IBAN, codice fiscale, carte a 4 gruppi, telefoni
internazionali e italiani (con e senza separatori), IPv4.

Terzo giro (QA avversaria, test negativi prima del fix): la primitiva vive
in `Modules\Xot\Actions\Log\MaskLogPiiAction` e Activity la estende,
perche' anche `Xot\LogResource` mostra contenuto di log e col grezzo era la
scorciatoia che vanificava il mascheramento. Coperti anche: chiavi composte
(`access_token`, `client_secret`, `x-api-key`, camelCase, `session_id`,
cookie di sessione), `Authorization: Basic` e Digest, segreti tra
virgolette con spazi, credenziali in URL, email URL-encoded, IBAN
minuscolo, carte continue e Amex, IPv6, JWT, chiavi con prefisso noto
(AWS/GitHub/Slack/Stripe/Google), blocchi PEM, telefoni continui con
prefisso e fissi senza separatori. Ripiego config per host senza Activity:
`xot.log_viewer.mask_pii`.

Quando agisce:

Il mascheramento avviene prima di ricerca e filtro in
`BuildLogViewerStateAction` (niente oracolo sulla presenza di un valore
grezzo), vale per il download completo (`DownloadLogFileAction`, streaming
riga per riga, nome file scaricato mascherato, riga oltre 256 KiB come
segnaposto) e per la coda mostrata da `Xot\LogResource`
(`LogMutators::getFileContent()`). Lo stato della pagina non porta il
contenuto grezzo della coda, solo i metadati. Nessuna via restituisce il
grezzo con la configurazione di difetto.

Residuo dichiarato: i nomi dei file nell'albero della pagina restano nel
payload Livewire (servono a selezionare il file); mascherare solo il testo
visibile non li toglierebbe dalla sorgente HTML. Servirebbero id opachi:
decisione separata.

### Effetti collaterali

- Nessuna scrittura: il file di log non cambia.

### Errori

- Se un'espressione regolare fallisce non c'è eccezione: l'intero testo diventa `[masked]`.

### Non fa

Filtro su pattern, non anonimizzazione: nomi propri, indirizzi postali e
formati esotici possono restare. L'accesso resta limitato
(`AuthorizeLogAccessAction`). Rovescio fail-closed: un id di 10 cifre che
inizia per 3 e' mascherato come cellulare. Timestamp, livelli e stack trace
restano leggibili (test dedicato).

<a id="parse-log-entries-action-82a95eccb5"></a>

## ParseLogEntriesAction

Fonte `contracts/parse-log-entries-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ParseLogEntriesAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\ParseLogEntriesAction"
qmd: "contract ParseLogEntriesAction activity log parsing voci Monolog formato data livello stack trace ACT-LOGPARSE"
~~~

</details>

Divide il testo di un log nel formato Monolog di Laravel in voci. Funzione pura.

### Input

- `string $text`: testo grezzo, per esempio la coda letta da `ReadLogTailAction`.

### Output

- `list<LogEntryData>`: per ogni voce `timestamp`, `environment`, `level`, `message`, `body` (corpo con `rtrim`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGPARSE-INV-1 | Ogni riga `[data ora] ambiente.LIVELLO:` apre una voce; le righe successive (stack trace, contesto) restano nella stessa voce. | ACT-LOGPARSE-INV-1 |
| ACT-LOGPARSE-INV-2 | Le righe iniziali senza intestazione formano una voce grezza con `timestamp`, `environment`, `level` null. | ACT-LOGPARSE-INV-2 |
| ACT-LOGPARSE-INV-3 | Testo vuoto o solo righe vuote iniziali: nessuna voce vuota; righe finali vuote rimosse. | ACT-LOGPARSE-INV-3 |
| ACT-LOGPARSE-INV-4 | `\r\n` e `\r` sono normalizzati a `\n`. | ACT-LOGPARSE-INV-4 |
| ACT-LOGPARSE-INV-5 | Il livello è salvato in maiuscolo. | ACT-LOGPARSE-INV-5 |

### Effetti collaterali

Nessuno.

### Errori

- Nessuno dichiarato. `Safe\preg_match` lancerebbe in caso di errore della regex (non atteso con il pattern fisso).

### Non fa

- Non decodifica il JSON del contesto.
- Non valida la data né distingue gli ambienti.

<a id="read-log-tail-action-4c550f45c0"></a>

## ReadLogTailAction

Fonte `contracts/read-log-tail-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ReadLogTailAction"
module: Activity
owner: Activity
status: accepted
updated: 2026-11-26
action: "Modules\\Activity\\Actions\\Log\\ReadLogTailAction"
qmd: "contract ReadLogTailAction activity log lettura coda file byte limite 4 MiB UTF-8 riga parziale ACT-LOGTAIL"
~~~

</details>

Legge solo gli ultimi N byte di un file di log, senza caricarlo intero in memoria.

### Input

- `string $absolutePath`: percorso assoluto già risolto da `GetLogFilePathAction`.
- `int $maxBytes = 262144` (256 KiB): richiesta; il valore effettivo è limitato tra 1024 byte e 4 MiB.

### Output

- `LogTailData`: `content` (UTF-8 valido), `size` (dimensione del file), `bytesRead`, `truncated` (true se la coda è solo una parte del file).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACT-LOGTAIL-INV-1 | Non si legge mai più di `min(max(maxBytes, 1024), 4 MiB)` byte, anche se richiesto di più. | ACT-LOGTAIL-INV-1 |
| ACT-LOGTAIL-INV-2 | Se il file è più grande della finestra si legge la coda; se il blocco contiene un a capo, la prima riga parziale è scartata. | ACT-LOGTAIL-INV-2 |
| ACT-LOGTAIL-INV-3 | File vuoto: `content=''`, `size=0`, `truncated=false`, nessuna lettura. | ACT-LOGTAIL-INV-3 |
| ACT-LOGTAIL-INV-4 | I byte non UTF-8 sono ripuliti con `mb_scrub`. | ACT-LOGTAIL-INV-4 |
| ACT-LOGTAIL-INV-5 | File inesistente o non leggibile: `RuntimeException` con messaggio generico, prima di qualsiasi lettura. Limite noto: il test asserisce solo il tipo `RuntimeException`, non il messaggio. | ACT-LOGTAIL-INV-5 |

### Effetti collaterali

- Lettura del file (`filesize`, `fopen` in `rb`, `fseek`, `stream_get_contents`); handle chiuso in `finally`.
- Nessuna scrittura.

### Errori

- `RuntimeException` per file mancante, non leggibile o non posizionabile. Il messaggio non contiene il percorso.

### Non fa

- Non cerca nel file intero: ricerca e filtri valgono solo sulla finestra letta.
- Se il blocco letto non contiene alcun a capo, la prima riga resta parziale (il codice tiene il blocco così com'è).
- `bytesRead` è la lunghezza del contenuto dopo il taglio della prima riga, non dei byte letti dal disco.
