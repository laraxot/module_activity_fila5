---
title: "Activity · Dati, modelli e migrazioni"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, activity, dati]
qmd: "Activity Dati, modelli e migrazioni"
---

# Activity · Dati, modelli e migrazioni

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [⚠️ CRITICAL: MAI FARE migrate:refresh/fresh/rollback O --force 🔴🔴](#critical-migration-constraints-aab72afb3c) · `critical-migration-constraints.md` · stato draft
- [Activity Module: Database Schema](#database-schema-80f76cc847) · `database-schema.md` · stato draft
- [Activity: Migrazioni](#migrations-4b178d34aa) · `migrations.md` · stato draft

<a id="critical-migration-constraints-aab72afb3c"></a>

## ⚠️ CRITICAL: MAI FARE migrate:refresh/fresh/rollback O --force 🔴🔴

Fonte `critical-migration-constraints.md` · stato draft

#### I Dati Sono SACRI

**QUESTO È UN PROMEMORIA PERMANENTE PER TUTTI GLI AI AGENTI**

##### ❌ MAI E POI MAI FARE

```bash
php artisan migrate:refresh    # CANCELLA I DATI
php artisan migrate:fresh      # CANCELLA I DATI
php artisan migrate:rollback   # CANCELLA I DATI
php artisan migrate --force    # PERICOLOSO IN PRODUZIONE
```

##### ✅ SOLO FARE QUESTO

```bash
php artisan migrate                         # ✅ Preserva i dati
php artisan migrate --path=...              # ✅ Preserva i dati

# Produzione (con backup e maintenance)
php artisan down                            # Maintenance mode
mysqldump -u user -p db > backup.sql        # Backup
php artisan migrate --path=...              # Migration SENZA --force
php artisan up                              # Riattiva
```

#### Perché

Le migration Laraxot sono **IDEMPOTENTI**:
- Usano `if (! $this->hasColumn())`
- Aggiungono solo ciò che manca
- **NON cancellano MAI i dati**

`migrate:refresh` esegue `down()` che **DISTRUGGE** la tabella e **CANCELLA** tutti i dati.

`migrate --force` **BYPASSA LA SICUREZZA** di produzione:
- Nessuna conferma richiesta
- Può eseguire migration distruttive
- **SOLO per CI/CD automatizzato**

#### Conseguenze

Se esegui `migrate:refresh`:
1. **Perdi tutti i dati** nella tabella
2. **Violazione grave** delle regole del progetto
3. **Devi ripristinare** da backup

Se esegui `migrate --force` in produzione:
1. **Bypassi le protezioni** di Laravel
2. **Rischio corruzione** dati
3. **Possibile downtime** non pianificato

#### Documentazione Completa

📖 `laravel/Modules/Activity/docs/errori/MAI_FARE_MIGRATE_REFRESH.md`

#### Regole Correlate

- [Forward-Only Philosophy](../../docs/claude/project-rules-summary.md)
- [qwen.md](../../qwen.md) - Sezione 7: Database SACRO
- [AGENTS.md](../../AGENTS.md) - Regola Critica

---

**URLATO PER ESSERE LETTO PRIMA DI OGNI MIGRATION** 🔴🔴🔴


<a id="database-schema-80f76cc847"></a>

## Activity Module: Database Schema

Fonte `database-schema.md` · stato draft

#### activities Table

```sql
id BIGINT PRIMARY KEY AUTO_INCREMENT
log_name VARCHAR(255) DEFAULT 'default'
description TEXT
subject_id UUID NULL
subject_type VARCHAR(255) NULL
causer_id UUID NULL
causer_type VARCHAR(255) NULL
properties LONGTEXT (JSON)
created_at, updated_at TIMESTAMP
```

- **Polymorphic:** subject_id + subject_type (can be any model)
- **Causer:** User performing the action
- **Properties:** JSON metadata (email, old values, etc.)


<a id="migrations-4b178d34aa"></a>

## Activity: Migrazioni

Fonte `migrations.md` · stato draft

Bridge minimale alla **fonte canonica**:

> **docs/wiki/rules/migration-convention-zen.md**

Non duplicare la filosofia qui. Questa pagina è solo un ponte.

---

#### Regola rapida per Activity

- Tutte le migrazioni estendono `XotBaseMigration`
- Nessun `protected $connection` (si ricava dal modello)
- Nomi file: `YYYY_MM_DD_HHMMSS_create_<tabella>_table.php`
- Parità: 1 migrazione = 1 modello = 1 seeder = 1 factory

#### Riferimenti

- Regola tecnica: `.kilo/rules/migration-xot-base-standard.md`
- Pattern completo: `docs/wiki/patterns/migration-xot-base-pattern.md`
- Zen: `docs/wiki/rules/migration-convention-zen.md`
