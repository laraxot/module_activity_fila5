<?php

declare(strict_types=1);

<<<<<<< .merge_file_rUPaTk
namespace Modules\Activity\Tests\Unit\Models;
<<<<<<< .merge_file_BjvaOT
=======
uses(TestCase::class);

use Modules\Activity\Models\Snapshot;
use Modules\Activity\Tests\TestCase;
use Spatie\EventSourcing\Snapshots\EloquentSnapshot;

describe('Snapshot Business Logic', function () {
    test('snapshot has correct connection configured', function () {
        $reflection = new ReflectionClass(Snapshot::class);
        $property = $reflection->getProperty('connection');
        $property->setAccessible(true);

        expect($property->getValue($reflection->newInstanceWithoutConstructor()))->toBe('activity');
    });

    test('snapshot has expected fillable fields for event sourcing', function () {
        $reflection = new ReflectionClass(Snapshot::class);
        $property = $reflection->getProperty('fillable');
        $property->setAccessible(true);

        $expectedFillable = [
=======

use Modules\Activity\Models\Snapshot;
use Modules\Activity\Tests\TestCase;
use ReflectionClass;

uses(TestCase::class);

/*
 * Configurazione dichiarata del modello Snapshot (event sourcing Spatie).
 * La connessione effettiva in testing e' coperta da tests/Unit/SnapshotModelTest.
 */
describe('Snapshot Business Logic', function (): void {
    test('snapshot declares the activity connection outside testing', function (): void {
        $property = new ReflectionClass(Snapshot::class)->getProperty('connection');

        expect($property->getDefaultValue())->toBe('activity');
    });

    test('snapshot has expected fillable fields for event sourcing', function (): void {
        expect(new Snapshot()->getFillable())->toBe([
>>>>>>> .merge_file_qdLqL2
            'id',
            'aggregate_uuid',
            'aggregate_version',
            'state',
            'created_at',
            'updated_at',
<<<<<<< .merge_file_BjvaOT
        ];

        expect($property->getValue($reflection->newInstanceWithoutConstructor()))->toEqual($expectedFillable);
    });

    test('snapshot extends eloquent snapshot from spatie', function () {
        expect(is_subclass_of(Snapshot::class, EloquentSnapshot::class))->toBeTrue();
    });

    test('snapshot documents its persisted columns as property annotations', function () {
        $reflection = new ReflectionClass(Snapshot::class);
        $docComment = $reflection->getDocComment();

        // La classe non dichiara @method: le query (whereAggregateVersion, ...) sono magic di Eloquent/Spatie.
        // Cio' che il modello documenta davvero sono le colonne persistite.
        expect($docComment)->toBeString();
        expect($docComment)->toContain('@property string $aggregate_uuid');
        expect($docComment)->toContain('@property int $aggregate_version');
        expect($docComment)->toContain('$state');
    });
});
>>>>>>> .merge_file_LlatU0
=======
        ]);
    });

    test('snapshot documents its persisted columns as property annotations', function (): void {
        $docComment = new ReflectionClass(Snapshot::class)->getDocComment();

        expect($docComment)->toBeString()
            ->toContain('@property string $aggregate_uuid')
            ->toContain('@property int $aggregate_version')
            ->toContain('$state');
    });
});
>>>>>>> .merge_file_qdLqL2
