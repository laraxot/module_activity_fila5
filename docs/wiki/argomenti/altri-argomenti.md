---
title: "Activity · Altri argomenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, activity, altri-argomenti]
qmd: "Activity Altri argomenti"
---

# Activity · Altri argomenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Bad Practices – Activity](#bad-practices-28379efec5) · `bad_practices.md` · stato draft
- [Glossario di dominio Activity](#glossary-d3ab3df725) · `glossary.md`
- [import placeholder](#import-placeholder-24ba7f7393) · `import-placeholder.md` · stato draft

<a id="bad-practices-28379efec5"></a>

## Bad Practices – Activity

Fonte `bad_practices.md` · stato draft

#### ❌ Log delle attività senza livello di severità
Crea noise utile solo se si usa un filtro `level`.

#### ❌ Mancanza di indicizzazione per query frequenti
Aggiungi indici su `user_id`, `log_name`, `created_at`.

#### ❌ Dati duplicati nei "properties" JSON
Normalizza campi ricorrenti in tabelle distinte per query efficienti.


<a id="glossary-d3ab3df725"></a>

## Glossario di dominio Activity

Fonte `glossary.md`

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Activity/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Attività | Riga del registro delle operazioni, sul modello Spatie activity log. | `app/Models/Activity.php` |
| Evento memorizzato | Evento persistito per la ricostruzione dello storico. | `app/Models/StoredEvent.php` |
| Snapshot | Stato salvato di un aggregato. | `app/Models/Snapshot.php` |
| Visualizzatore log | Pagina Filament che elenca e legge i file di `storage/logs`. | `app/Filament/Pages/LogViewer.php` |
| Percorso del file di log | Unico punto che trasforma il nome scelto in un percorso dentro la cartella dei log. | `app/Actions/Log/GetLogFilePathAction.php` |
| Cartella dei log | Percorso reale della cartella, `storage/logs` salvo diversa indicazione. | `app/Actions/Log/GetLogDirectoryAction.php` |


<a id="import-placeholder-24ba7f7393"></a>

## import placeholder

Fonte `import-placeholder.md` · stato draft
