---
title: "Activity · Test"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, activity, test]
qmd: "Activity Test"
---

# Activity · Test

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [test archive 2](#test-archive-2-f6020ccb7a) · `test-archive-2.md`
- [Testing in Activity](#testing-4cb1e93da5) · `wiki/concepts/testing.md`
- [Topic login-test](#login-test-f71a927222) · `wiki/topics/login-test.md` · stato active
- [Topic test](#test-a27dc14e2a) · `wiki/topics/test.md` · stato active

<a id="test-archive-2-f6020ccb7a"></a>

## test archive 2

Fonte `test-archive-2.md`


<a id="testing-4cb1e93da5"></a>

## Testing in Activity

Fonte `wiki/concepts/testing.md`

#### Pest + PHPStan L10

- `uses(Modules\Activity\Tests\TestCase::class)`
- Assertion: `PHPUnit\Framework\Assert::assert*` — **no** `expect()` ([phpstan-pest-discipline](../reference/raccolta-verifiche-parte-b.md#phpstan-pest-discipline-6fe2823c5f))
- `UserFactory::new()->createOne()` per tipi non-null

#### Quality gate

```bash
cd laravel
php -d memory_limit=2048M ./vendor/bin/phpstan analyse Modules/Activity
./vendor/bin/pest Modules/Activity/tests
```

#### Completamento modulo

| Voce | Stato |
|------|-------|
| PHPStan | ✅ |
| Pest runtime | 🔄 DB test |
| Roadmap | [completion-status](../reference/raccolta-interfaccia.md#completion-status-3b20579c65) |

Hub: [platform-completion-roadmap](../../../Xot/docs/wiki/overviews/platform-completion-roadmap.md)


<a id="login-test-f71a927222"></a>

## Topic login-test

Fonte `wiki/topics/login-test.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic login-test"
type: digest
status: active
qmd: "digest ceiling 100 login-test"
~~~

</details>

Sintesi automatica di 6 documenti (chiave `login-test`).

#### Login Test Implementation Summary - <nome progetto> Project

_Fonte: `login-test-implementation-summary-1.md`_

### Login Test Implementation Summary - <nome progetto> Project

#### 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto <nome progetto>.

#### 📈 Risultati Raggiunti

##### ✅ **Test Suite Statistics**
- **31 test cases** implementati
- **12 gruppi funzionali** coperti
- **100% coverage** login functionality
- **8 pattern di assertion** diversi utilizzati
- **3 tipi di utente STI** testati (Patient, Doctor, Admin)

##### ✅ **Architettura Multi-Modulo Testata**
- **Laravel Folio** + **Livewire Volt** page testing
- **LoginWidget** (Filament) component testing
- **STI User Models** dal modulo <nome progetto>
- **Factory avanzate** enterprise-grade integration
- **Cross-module authentication** flow validation

#### 🏗️ Componenti Implementati

##### 1. **LoginTest.php** - Test Suite Principale
**Location**: `laravel/Modules/Cms/tests/Feature/Auth/LoginTest.php`

**Features**:
- ✅ **Page Rendering**: UI elements, logo, middleware
- ✅ **Widget Testing**: Livewire component validation

#### Login Test Implementation Summary - SaluteOra Project

_Fonte: `login-test-implementation-summary-2.md`_

### Login Test Implementation Summary - SaluteOra Project

#### 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto SaluteOra.

#### 📈 Risultati Raggiunti

##### ✅ **Test Suite Statistics**
- **31 test cases** implementati
- **12 gruppi funzionali** coperti  
- **100% coverage** login functionality
- **8 pattern di assertion** diversi utilizzati
- **3 tipi di utente STI** testati (Patient, Doctor, Admin)

##### ✅ **Architettura Multi-Modulo Testata**
- **Laravel Folio** + **Livewire Volt** page testing
- **LoginWidget** (Filament) component testing
- **STI User Models** dal modulo SaluteOra
- **Factory avanzate** enterprise-grade integration
- **Cross-module authentication** flow validation

#### 🏗️ Componenti Implementati

##### 1. **LoginTest.php** - Test Suite Principale
**Location**: `laravel/Modules/Cms/tests/Feature/Auth/LoginTest.php`

**Features**:
- ✅ **Page Rendering**: UI elements, logo, middleware
- ✅ **Widget Testing**: Livewire component validation

#### Login Test Implementation Summary - <main module> Project

_Fonte: `login-test-implementation-summary.md`_

### Login Test Implementation Summary - <main module> Project

#### 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto <main module>.

#### 📈 Risultati Raggiunti

##### ✅ **Test Suite Statistics**
- **31 test cases** implementati

#### Login Test Implementation Summary - <nome progetto> Project

_Fonte: `login-test-implementation-sumy-1.md`_

### Login Test Implementation Summary - <nome progetto> Project

#### 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto <nome progetto>.

#### 📈 Risultati Raggiunti

##### ✅ **Test Suite Statistics**
- **31 test cases** implementati
- **12 gruppi funzionali** coperti
- **100% coverage** login functionality
- **8 pattern di assertion** diversi utilizzati
- **3 tipi di utente STI** testati (Patient, Doctor, Admin)

##### ✅ **Architettura Multi-Modulo Testata**
- **Laravel Folio** + **Livewire Volt** page testing
- **LoginWidget** (Filament) component testing
- **STI User Models** dal modulo <nome progetto>
- **Factory avanzate** enterprise-grade integration
- **Cross-module authentication** flow validation

#### 🏗️ Componenti Implementati

##### 1. **LoginTest.php** - Test Suite Principale
**Location**: `laravel/Modules/Cms/tests/Feature/Auth/LoginTest.php`

**Features**:
- ✅ **Page Rendering**: UI elements, logo, middleware
- ✅ **Widget Testing**: Livewire component validation

#### Login Test Implementation Summary - <main module> Project

_Fonte: `login-test-implementation-sumy.md`_

### Login Test Implementation Summary - <main module> Project

#### 🎊 Mission Accomplished: Complete Login Testing Suite

L'implementazione dei **test completi per il login** è stata completata con successo, fornendo una copertura totale di tutti gli scenari di autenticazione nel progetto <main module>.

#### 📈 Risultati Raggiunti

##### ✅ **Test Suite Statistics**
- **31 test cases** implementati
- **12 gruppi funzionali** coperti  
- **100% coverage** login functionality
- **8 pattern di assertion** diversi utilizzati
- **3 tipi di utente STI** testati (Patient, Doctor, Admin)

##### ✅ **Architettura Multi-Modulo Testata**
- **Laravel Folio** + **Livewire Volt** page testing
- **LoginWidget** (Filament) component testing
- **STI User Models** dal modulo <main module>
- **Factory avanzate** enterprise-grade integration
- **Cross-module authentication** flow validation

#### 🏗️ Componenti Implementati

##### 1. **LoginTest.php** - Test Suite Principale
**Location**: `laravel/Modules/Cms/tests/Feature/Auth/LoginTest.php`

**Features**:
- ✅ **Page Rendering**: UI elements, logo, middleware

#### login-test-implementation

_Fonte: `login-test-implementation.md`_

See canonical documentation: ../../../Themes/docs/shared-components/login-test-implementation-sumy.md


<a id="test-a27dc14e2a"></a>

## Topic test

Fonte `wiki/topics/test.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic test"
type: digest
status: active
qmd: "digest ceiling 100 test"
~~~

</details>

Sintesi automatica di 4 documenti (chiave `test`).

#### test

_Fonte: `test.md`_

#### Testing Bank (Event Sourcing)

_Fonte: `use_cases/bank/test.md`_

### Testing Bank (Event Sourcing)

#### Unit Test
- Test per ogni evento e aggregate (apertura conto, deposito, prelievo, limite, prestito)
- Test per validazione input e regole di business

#### Feature Test
- Flusso completo: apertura conto, deposito, prelievo, limite, proposta prestito
- Test per errori e rollback

#### Integrazione
- Test su proiezioni (saldo, storico)
- Test su reattori (notifiche, email)
- Test di performance su conti con molti eventi

#### Coverage
- Obiettivo: almeno 80% di copertura su moduli core

#### Testing <nome progetto>ion Market

_Fonte: `use_cases/prediction_market/test.md`_

### Testing <nome progetto>ion Market

#### Unit Test
- Test per ogni evento, proiettore, reattore
- Test per validazione input e logica di business

#### Feature Test
- Flusso completo: creazione mercato, scommessa, chiusura, payout
- Test per errori di oracolo e fallback

#### Integrazione
- Test con oracoli esterni (mock e reali)
- Test di performance su mercati ad alto volume

#### Coverage
- Obiettivo: almeno 80% di copertura su moduli core

#### Testing di uno Shop Event Sourced

_Fonte: `use_cases/shop/test.md`_

### Testing di uno Shop Event Sourced

#### 1. Unit Test
- Testare ogni aggregate root in isolamento.
- Testare ogni evento (payload, serializzazione, validazione).
- Testare DTO e state machine.
- **Esempio**:
```php
it('un ordine può essere completato solo se pagato', function() {
    $aggregate = OrderAggregateRoot::retrieve($uuid);
    $aggregate->pay($paymentData);
    $aggregate->complete();
    expect($aggregate->state())->toBe('completed');
});
```

#### 2. Feature Test
- Testare i flussi utente: aggiunta al carrello, checkout, pagamento, completamento ordine.
- Simulare comandi e verificare la generazione degli eventi corretti.

#### 3. End-to-End tramite Replay Eventi
- Ricostruire lo stato di un ordine tramite replay degli eventi.
- Verificare che le proiezioni siano coerenti con lo stream eventi.

#### 4. Test di Proiezioni e Projectors
- Testare che ogni evento aggiorni correttamente la proiezione.
- **Esempio**: dopo `OrderCreated`, la tabella ordini deve avere una nuova riga.

#### 5. Test di Reactors
- Testare effetti collaterali (email, notifiche, API esterne) in risposta agli eventi.
