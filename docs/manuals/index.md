---
title: "Manuale Activity"
type: manuals-index
status: active
module: Activity
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale activity indice ingresso pannello ruoli menu problemi"
---

# Manuale Activity

Activity è il **registro di chi ha fatto cosa**: accessi, creazioni, modifiche e cancellazioni. Si consulta per audit e diagnosi: l'elenco **Attività** è di sola lettura per tutti, super-admin compreso.

## In breve

- **Dove**: pannello `/activity/admin`, accesso da `/activity/admin/login`
- **Per chi**: amministratori e super-admin; chi usa l'applicazione non deve fare nulla, la registrazione è automatica
- **Non fa**: non corregge i dati degli altri moduli e non ha pagine pubbliche

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Sapere chi ha modificato un dato | [Attività](manuale-utente.md#attività) |
| Leggere i log dell'applicazione | [Log di sistema](manuale-utente.md#log-di-sistema) |
| Cambiare i giorni di conservazione | [Impostazioni](manuale-utente.md#impostazioni) |
| Avere la prova di un'azione che mi riguarda | chiedila a un amministratore: la cerca lui nel registro |
| Segnalare un accesso che non riconosco | avvisa subito un amministratore e cambia la password |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Visitatore senza accesso | Vede solo la pagina di accesso: il registro contiene dati personali e non è mai pubblico |
| Utente dell'applicazione | Niente in questo pannello: le sue azioni sono registrate da sole. Non vede il registro degli altri e non può cancellare la cronologia |
| Chi ha i permessi `activity.*`, `stored_event.*`, `snapshot.*` | Le sole azioni corrispondenti al permesso |
| `activity::admin` | Entra nel pannello e consulta tutte le sezioni, tranne Log di sistema e Impostazioni |
| `super-admin` | Come sopra, più Log di sistema e Impostazioni |

Nessuno può creare, modificare o cancellare una riga di **Attività** dal pannello: lo nega `ActivityPolicy`. Le righe vecchie le toglie solo la pulizia pianificata.

Le liste mostrano a ciascuno solo i record che può vedere: i propri e quelli dei colleghi dello stesso gestore. Il super-admin li vede tutti.

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Attività | Elenco delle azioni registrate, con autore, soggetto e cambiamenti | [ActivityResource](../../app/Filament/Resources/ActivityResource.php) |
| Eventi archiviati | Eventi di dominio salvati: materiale tecnico di diagnosi | [StoredEventResource](../../app/Filament/Resources/StoredEventResource.php) |
| Snapshot | Stato salvato degli aggregati: materiale tecnico di diagnosi | [SnapshotResource](../../app/Filament/Resources/SnapshotResource.php) |
| Log di sistema | File di log dell'applicazione, con filtri e download | [LogViewer](../../app/Filament/Pages/LogViewer.php) |
| Impostazioni | Registrazione attiva, conservazione, nome del registro | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

## Compiti del super-admin

1. Verifica in **Impostazioni** che la registrazione sia attiva e che i giorni di conservazione (default 365) siano quelli decisi.
2. Ricorda che la pulizia è **automatica**: `activitylog:clean` è pianificato ogni notte alle 04:15 in `laravel/routes/console.php`. Per tenere le attività più a lungo, cambia il valore prima che scadano.
3. Dai l'accesso al pannello solo a chi serve: il registro contiene dati personali.
4. Dopo un rilascio, controlla che accessi e modifiche vengano ancora registrati.
5. Per delegare il Log di sistema serve la modalità `super_admin_or_permission` insieme al permesso `log.viewAny`: il solo permesso non basta.

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Non vedi la voce Log di sistema | Di default è riservata al super-admin | Chiedi a lui: non è un guasto |
| Non trovi un'azione avvenuta | Filtri ancora attivi, registro sbagliato o registrazione spenta in quel periodo | Togli i filtri e allarga la ricerca; se era spenta, l'azione non è recuperabile |
| Le attività vecchie sono sparite | Conservazione automatica | Aumenta i giorni in Impostazioni: vale per il futuro |
| Una riga sembra sbagliata | Il registro fotografa ciò che è successo | Segnalala: dal pannello non si può correggere, ed è voluto |

## Limiti e stato delle prove

- Le 7 schermate del manuale completo sono del 28 dicembre 2026, prese da super-admin su un'istanza di prova con dati sintetici; date, rotte e impronte in [screenshots.json](screenshots.json). Si rifanno con `node bin/capture-manuals.cjs Activity`. Il Log di sistema non è fotografato: mostrerebbe log veri.
- Autore e oggetto compaiono come tipo e identificativo, non con il nome.
- Prova per ruolo e prova di accessibilità non ancora eseguite.

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/Activity/app/Models/Policies/ActivityPolicy.php`: registro in sola lettura
- `laravel/Modules/Activity/config/config.php`: accesso al Log di sistema (`access`) e mascheramento dei dati (`mask_pii`)
- `laravel/routes/console.php`: pulizia pianificata
- `laravel/Modules/Activity/docs/manuals/screenshots.json`: data, rotta e impronta delle schermate

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev addbc54200, sha256 fonte: 2fd1fb78baf40a9f49976a3794c7270110782714deccb926db0d1874b31d134f); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md`, `user.md`, `admin.md`, `superadmin.md`, `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 6d27d611d0:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
