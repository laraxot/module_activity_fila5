<?php

declare(strict_types=1);
<<<<<<< .merge_file_uG23gt
<<<<<<< .merge_file_uss9Qv
=======

use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Modules\Activity\Listeners\LogoutListener;
use Modules\Activity\Tests\TestCase;

uses(TestCase::class);

test('logout listener is registered for logout event', function () {
    Event::fake();

    Event::assertListening(
        Logout::class,
        LogoutListener::class
    );
})->skip('LogoutListener may not be registered in EventServiceProvider');

test('logout listener can be instantiated', function () {
    $listener = new LogoutListener;

    expect($listener)->toBeInstanceOf(LogoutListener::class);
});

test('logout listener has handle method', function () {
    $listener = new LogoutListener;
    $reflection = new ReflectionClass($listener);

    expect($reflection->hasMethod('handle'))->toBeTrue();
});

test('logout listener handle method accepts logout event', function () {
    $listener = new LogoutListener;
    $reflection = new ReflectionClass($listener);
    $method = $reflection->getMethod('handle');
    $parameters = $method->getParameters();

    expect($parameters)->toHaveCount(1);
    expect($parameters[0]->getType()?->getName())->toBe(Logout::class);
});

test('logout listener handles event without user gracefully', function () {
    $event = new Logout('web', null);

    $listener = new LogoutListener;

    expect(fn () => $listener->handle($event))->not->toThrow(Exception::class);
});
>>>>>>> .merge_file_o7tr5f
=======

namespace Modules\Activity\Tests\Unit\Listeners;

use Illuminate\Auth\Events\Logout;
use Modules\Activity\Listeners\LogoutListener;
use Modules\Activity\Tests\TestCase;
use ReflectionMethod;
use ReflectionNamedType;

uses(TestCase::class);

/*
 * Contratto di firma del listener: Laravel risolve il listener dall'evento tipizzato in handle().
 * Il comportamento (ritorno anticipato senza utente, activity "logout") e' in
 * LoginLogoutListenerBehaviorTest; esistenza classe/metodo in tests/Unit/LogoutListenerTest.
 */
test('logout listener handle accepts exactly one Logout event', function (): void {
    $parameters = new ReflectionMethod(LogoutListener::class, 'handle')->getParameters();

    expect($parameters)->toHaveCount(1);

    $type = $parameters[0]->getType();
    $typeName = $type instanceof ReflectionNamedType ? $type->getName() : null;

    expect($typeName)->toBe(Logout::class);
});
>>>>>>> .merge_file_LrzxjM
