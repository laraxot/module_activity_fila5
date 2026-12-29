---
title: "Manuale utente — Pannello Activity"
document_type: guide
status: active
module: Activity
created: 2026-11-23
updated: 2026-12-28
qmd: "manuale utente activity pannello admin"
---

# Manuale utente — Pannello Activity

Questo manuale descrive il pannello del modulo **Activity**, su `/activity/admin`. Ogni schermata è una cattura reale, con
data e rotta nella didascalia e la sua impronta in `screenshots.json`. I dati che si vedono sono inventati per la prova.

## Scopo

Activity registra chi ha fatto cosa: accessi, creazioni, modifiche e cancellazioni. Il pannello serve a ricostruire un
fatto («chi ha eliminato questo contatto e quando?») e a leggere i log tecnici.

## Accesso

Pagina di accesso: `/activity/admin/login`. Campi **Email** e **Password** (il pulsante «Mostra password» la rende
leggibile), casella **Ricordami** e link **Hai smarrito la password?**.

![Pagina di accesso con i campi Email e Password, la casella Ricordami e il pulsante Accedi](assets/activity-admin-login.webp)

*Figura: pagina di accesso al pannello — schermata reale del 28 dicembre 2026 (`/activity/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Il registro è automatico: chi usa l'applicazione non deve fare nulla. Chi può fare cosa è riassunto
nell'[ingresso del modulo](index.md#chi-può-fare-cosa). Le schermate sono state prese con un utente `super-admin`; gli
altri ruoli non sono stati provati.

## Dashboard

Rotta: `/activity/admin`.

![Dashboard con i riquadri Impostazioni, Attività, Eventi archiviati, Log di sistema e Snapshot](assets/activity-admin-dashboard.webp)

*Figura: dashboard del pannello Activity — schermata reale del 28 dicembre 2026 (`/activity/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Un riquadro per ogni sezione a cui hai accesso. Le stesse voci sono nel menu: **Monitoraggio** e **Configurazione**.

## Attività

Rotta: `/activity/admin/activities`.

![Registro delle attività con descrizione, evento colorato, registro e data di creazione](assets/activity-admin-activities.webp)

*Figura: registro delle attività — schermata reale del 28 dicembre 2026 (`/activity/admin/activities`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Il registro, dalla voce più recente. **Evento** è un'etichetta colorata: Creato, Aggiornato, Eliminato. Il trattino
indica una voce senza evento, per esempio la consultazione di una pagina protetta.

Trovare un'attività:

1. scrivi una parola in **Cerca**, oppure premi **Filtra** e scegli il registro o l'evento;
2. se ti servono autore, oggetto o identificativi, aggiungi le colonne dal pulsante a destra di «Filtra»;
3. premi l'occhio per il dettaglio.

Il registro è di sola lettura per tutti, super-admin compreso (`ActivityPolicy`): dal pannello non si creano, non si modificano e non si cancellano attività.

### Dettaglio

![Dettaglio di un'attività con registro, descrizione, tipo e identificativo dell'autore, data](assets/activity-admin-activity-view.webp)

*Figura: dettaglio di un'attività — schermata reale del 28 dicembre 2026 (`/activity/admin/activities/{record}`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Mostra autore e oggetto con tipo e identificativo, non con il nome.

## Eventi archiviati

Rotta: `/activity/admin/stored-events`.

![Elenco degli eventi archiviati con classe dell'evento, proprietà e data](assets/activity-admin-stored-events.webp)

*Figura: elenco degli eventi archiviati — schermata reale del 28 dicembre 2026 (`/activity/admin/stored-events`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Eventi tecnici salvati dall'applicazione, utili a chi fa diagnosi. UUID e versioni si attivano dal pulsante delle colonne.

## Snapshot

Rotta: `/activity/admin/snapshots`.

![Elenco degli snapshot con UUID dell'aggregato, versione e data](assets/activity-admin-snapshots.webp)

*Figura: elenco degli snapshot — schermata reale del 28 dicembre 2026 (`/activity/admin/snapshots`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Fotografie dello stato di un oggetto a una certa versione. Eventi e snapshot sono la storia tecnica: non eliminarli per
«fare ordine».

## Log di sistema

Rotta: `/activity/admin/log-viewer`. A sinistra i file, a destra le voci dalla più recente. Puoi scegliere quanta parte
del file leggere, il livello (errori, avvisi…) e cercare nel testo; **Aggiorna** rilegge, **Scarica il file** lo salva.
Email, telefoni e token sono mascherati, ma il mascheramento va per schemi: tratta comunque i log come riservati. Per
questo la pagina non è fotografata.

## Impostazioni

Rotta: `/activity/admin/setting` (solo `super-admin`).

![Impostazioni del registro: registrazione attiva, giorni di conservazione, nome del registro e soggetti cancellati](assets/activity-admin-setting.webp)

*Figura: impostazioni del registro — schermata reale del 28 dicembre 2026 (`/activity/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

| Campo | Cosa fa |
|---|---|
| Registra le attività | Spento: nessuna attività viene più scritta nel registro |
| Giorni di conservazione | Ogni notte alle 04:15 le attività più vecchie vengono cancellate da sole (`laravel/routes/console.php`) |
| Nome del registro predefinito | Usato quando il codice non ne indica uno; cambiarlo separa le voci nuove dalle vecchie |
| Mostra i soggetti cancellati | Mostra il soggetto anche se il record è stato cancellato |

Abbassare i giorni di conservazione fa perdere per sempre le voci più vecchie alla prima pulizia.

## Se qualcosa non va

Il registro risponde a «chi ha fatto cosa, e quando»: si consulta, non si corregge.

- **Non trovo un'azione che so essere avvenuta**: togli i filtri e controlla il nome del registro. Se «Registra le attività»
  era spento in quel periodo, l'azione non è stata scritta e non si può ricostruire.
- **Le attività vecchie spariscono**: è la conservazione automatica. Per tenerle di più, alza i giorni prima che scadano.
- **Non vedo «Log di sistema»**: di norma lo apre solo il super-admin (`log_viewer.access` in `config/config.php`). Non è un guasto.

## Tastiera, zoom e telefono

Il pannello deve potersi usare anche solo con **Tab** e **Invio** e con lo zoom del browser (Ctrl e +). Se un
pulsante non si raggiunge o non si legge, segnala pagina e passo: è un difetto da correggere, non un tuo errore.

## Riferimenti per gli agenti AI

@see laravel/Modules/Activity/app/Filament/Resources
@see laravel/Modules/Activity/app/Filament/Pages
@see laravel/Modules/Activity/app/Models/Policies/ActivityBasePolicy.php
@see laravel/Modules/Activity/app/Models/Policies/ActivityPolicy.php
