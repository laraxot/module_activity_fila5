# Activity — audit trail e log attività — manuale superadmin

## Scopo

Registrare chi ha fatto cosa: azioni utente, cambiamenti ai modelli, eventi memorizzati e snapshot, per audit e diagnosi. Il superadmin garantisce permessi,
configurazione e confini del modulo.

## Operazioni

1. Verifica in SettingPage le impostazioni del modulo.
2. Controlla che login/logout e cambiamenti ai modelli vengano registrati dopo ogni rilascio.
3. Gestisci permessi di accesso al pannello: il log contiene dati personali e va limitato.
4. Pianifica retention e archiviazione di attività, snapshot ed eventi.

## Limiti e responsabilità

Il superadmin può tutto: ogni azione va fatta con motivo e, dove
possibile, lasciando traccia in Activity. Non usare il superadmin
per il lavoro quotidiano.

## Errori frequenti

- Permessi troppo larghi «per comodità».
- Moduli doppioni montati invece di fondere le funzioni nel
  mattoncino canonico.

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
