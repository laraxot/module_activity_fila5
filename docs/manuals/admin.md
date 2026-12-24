# Activity — audit trail e log attività — manuale admin

## Scopo

Registrare chi ha fatto cosa: azioni utente, cambiamenti ai modelli, eventi memorizzati e snapshot, per audit e diagnosi.

## Accesso

Pannello admin Filament, con i permessi assegnati al tuo ruolo.
Superfici: Attività (ActivityResource), Snapshot (SnapshotResource), Eventi memorizzati (StoredEventResource); pagine Dashboard, ListLogActivities, LogViewer, SettingPage; gruppo di navigazione «Monitoraggio».

## Operazioni

1. Accedi al pannello admin e apri il gruppo «Monitoraggio».
2. In «Attività» cerca per Nome Log, Descrizione, Tipo Soggetto o Tipo Causatore per ricostruire chi ha fatto cosa.
3. Apri il dettaglio di un'attività per vedere soggetto, causatore e cambiamenti.
4. Usa LogViewer e ListLogActivities per i log applicativi.
5. Consulta Snapshot ed Eventi memorizzati per lo stato salvato e gli eventi di dominio.

## Limiti

Non modificare o cancellare attività per «correggere» la storia: l'audit deve restare fedele. Redazione attributi sensibili e ripristino sono azioni delicate, da usare solo con motivo documentato.

## Errori frequenti

- Creare doppioni invece di cercare prima.
- Usare il modulo per dati che appartengono a un altro mattoncino:
  rispetta i confini indicati nel README dei manuali.

## Screenshot

Screenshot reali già presenti in repo (catturati dall'app, vedi `docs/manuals/screenshots.json`):
- `docs/manuals/assets/activity-admin-login.webp`
- `docs/manuals/assets/activity-admin-dashboard.webp`
- `docs/manuals/assets/activity-admin-activities.webp`
- `docs/manuals/assets/activity-admin-activities-create.webp`
- `docs/manuals/assets/activity-admin-log-viewer.webp`
- `docs/manuals/assets/activity-admin-setting.webp`
- `docs/manuals/assets/activity-admin-snapshots.webp`
- `docs/manuals/assets/activity-admin-snapshots-create.webp`
- `docs/manuals/assets/activity-admin-stored-events.webp`
- `docs/manuals/assets/activity-admin-stored-events-create.webp`
- `docs/screenshots/event-detail-page.png`

### Screenshot da catturare

Da catturare quando l'app gira con dati di esempio, nessun mockup:
- [ ] Dettaglio attività con cambiamenti prima/dopo (admin, attività di modifica modello)
- [ ] LogViewer con filtro per livello (admin)
