# Manuali Activity — audit trail e log attività

Scopo del modulo: registrare chi ha fatto cosa: azioni utente, cambiamenti ai modelli, eventi memorizzati e snapshot, per audit e diagnosi.

Superfici reali verificate nel codice: Attività (ActivityResource), Snapshot (SnapshotResource), Eventi memorizzati (StoredEventResource); pagine Dashboard, ListLogActivities, LogViewer, SettingPage; gruppo di navigazione «Monitoraggio».

## Tipi di utente che interagiscono davvero

| Tipo | Interagisce? | Perché |
|---|---|---|
| Utente normale | non interagisce direttamente | L'utente normale non ha un pannello Activity: le sue azioni vengono registrate automaticamente (login, logout, creazione/modifica/cancellazione modelli). Non vede il log e non deve fare nulla. Se gli serve una prova di un'azione, la chiede a un admin. |
| Admin | Sì, pannello Filament | Gestisce le risorse del modulo con permessi granulari |
| Superadmin | Sì | Permessi, configurazione, decisioni riservate e verifiche di confine |

## Manuali

- [Utente normale](user.md)
- [Admin](admin.md)
- [Superadmin](superadmin.md)

Gli screenshot sono solo reali: quelli esistenti sono referenziati,
gli altri sono elencati come da catturare in ogni manuale.
