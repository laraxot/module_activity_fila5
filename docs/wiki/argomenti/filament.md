---
title: "Activity · Filament"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, activity, filament]
qmd: "Activity Filament"
---

# Activity · Filament

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Scopo](#filament-blueprint-82c6c23695) · `bmad/filament-blueprint.md` · stato active
- [Activity Module Filament Resource Guidelines](#filament-resource-guidelines-2983a7c21d) · `filament_resource_guidelines.md` · stato draft
- [Filament v4 Icon Size Attribute Fix](#filament-v4-icon-size-fix-a9e33afd62) · `filament/filament_v4_icon_size_fix.md` · stato superseded
- [Documento unificato](#filament-v4-upgrade-7b55f9facd) · `filament/archive/FILAMENT_V4_UPGRADE.md` · stato merged · archivio
  - variante [`filament/filament_v4_upgrade.md`](#filament-v4-upgrade-7312ac4305)
- [Topic filament-errors](#filament-errors-fcacdf89eb) · `wiki/topics/filament-errors.md` · stato active

<a id="filament-blueprint-82c6c23695"></a>

## Scopo

Fonte `bmad/filament-blueprint.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament Blueprint: Activity"
type: filament-blueprint
status: active
module: Activity
created: 2026-10-16
updated: 2026-10-20
tags: [bmad, filament, blueprint, activity]
qmd: "filament blueprint activity xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
~~~

</details>

Contratto Filament del modulo **Activity**: chrome BO e/o widget FO senza violare
i confini di dominio.

#### Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot: mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.

#### Resource / widget

- `ActivityResource`
- `SnapshotResource`
- `StoredEventResource`

#### Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

#### Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

#### PHPStan

Filament e test del modulo passano da `laravel/phpstan.neon` solo; ogni turn non banale riallinea verso `analyse Modules` a zero senza conferma. Memoria: [phpstan-modules-zero-standing-order](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab).

#### Related

- Planning: [bmad-planning.md](../../bmad-planning.md)
- Brainstorming: [bmad-brainstorming.md](../reference/raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)


<a id="filament-resource-guidelines-2983a7c21d"></a>

## Activity Module Filament Resource Guidelines

Fonte `filament_resource_guidelines.md` · stato draft

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="filament-v4-icon-size-fix-a9e33afd62"></a>

## Filament v4 Icon Size Attribute Fix

Fonte `filament/filament_v4_icon_size_fix.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament v4 Icon Size Attribute Fix"
type: note
updated: 2026-10-07
tags: [docs, activity, filament]
qmd: "filament v4 icon size attribute fix activity"
status: superseded
superseded_by: filament-v4-icon-size-fix-attribute.md
~~~

</details>

Testo uguale o quasi a [Filament v4 Icon Size Attribute Fix](../reference/raccolta-interfaccia.md#filament-v4-icon-size-fix-aca2c21e98). Originale: `git cat-file -p 90e97d149467709fa8f89f9df6dc48ea5e2bf7ad`.


<a id="filament-v4-upgrade-7b55f9facd"></a>

## Documento unificato

Fonte `filament/archive/FILAMENT_V4_UPGRADE.md` · stato merged · archivio

<a id="filament-v4-upgrade-7312ac4305"></a>

Testo uguale o quasi a [Filament v4 Upgrade Documentation](../reference/raccolta-interfaccia.md#filament-v4-upgrade-7cbe068361), [📚 **Indice Documentazione Modulo Activity**](documentazione-e-agenti.md#00-index-f489bcc7b9), [Activity](documentazione-e-agenti.md#readme-variante-del-modulo-ded11826a9). Originale: `git cat-file -p 8e111a48f363ee0d5bd5cd98d90b3e4b86c720cb`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Activity/docs/wiki/argomenti/filament.md`.

Righe presenti solo qui:

Questo file era un duplicato esatto che differiva solo per maiuscole/minuscole, in violazione della regola no-case-only-variations. Il contenuto canonico si trova in [filament_v4_upgrade.md](#filament-v4-upgrade-7312ac4305).

**References**

Variante `filament/filament_v4_upgrade.md` di `filament/archive/FILAMENT_V4_UPGRADE.md`: nessuna riga in più.
```text
title: "Filament v4 Upgrade Documentation"
tags: [docs, activity, filament]
qmd: "filament v4 upgrade documentation activity"
```


<a id="filament-errors-fcacdf89eb"></a>

## Topic filament-errors

Fonte `wiki/topics/filament-errors.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic filament-errors"
type: digest
status: active
qmd: "digest ceiling 100 filament-errors"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `filament-errors`).

#### Errori Comuni Filament nel Modulo Activity

_Fonte: `filament-errors-2.md`_

### Errori Comuni Filament nel Modulo Activity

#### Errori di Metodi Statici

##### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...
      ];

## Errori Comuni Filament nel Modulo Activity

_Fonte: `filament-errors-duplicate.md`_

# Errori Comuni Filament nel Modulo Activity

## Errori di Metodi Statici

### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...
      ];

## Errori Comuni Filament nel Modulo Activity

_Fonte: `filament-errors.md`_

# Errori Comuni Filament nel Modulo Activity

## Errori di Metodi Statici

### 1. getTableColumns() non può essere statico

**Errore:**
```php
Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\ActivityResource\Pages\ListActivities

Cannot make non static method Filament\Resources\Pages\ListRecords::getTableColumns() static in class Modules\Activity\Filament\Resources\SnapshotResource\Pages\ListSnapshots
```

**Causa:**
Il metodo `getTableColumns()` è definito come non statico nella classe base `ListRecords` di Filament, quindi non può essere dichiarato come statico nelle classi che lo estendono. Questo errore si verifica in:
- `ListActivities.php`
- `ListSnapshots.php`

**Soluzione:**
- Rimuovere il modificatore `static` dal metodo:
  1. Se la tua pagina estende `XotBaseListRecords`, **rimuovi completamente** l'override di `getTableColumns()` e utilizza `getListTableColumns()` per definire le colonne:
  ```php
  public function getListTableColumns(): array
  {
      return [
          TextColumn::make('id')
              ->sortable()
              ->label('ID'),
          // ... altre colonne ...
```
