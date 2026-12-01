<?php

declare(strict_types=1);

namespace Modules\Activity\Tests\Unit\Actions;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use Modules\Activity\Actions\LogActivityAction;
use Modules\Activity\Models\Activity;
use Modules\Activity\Tests\TestCase;

uses(TestCase::class);

test('LogActivityAction execute rifiuta user non User', function (): void {
    $nonUser = new class extends Model
    {
        protected $table = 'stub_users';
    };

    $action = new LogActivityAction(
        type: 'test_event',
        user: $nonUser,
    );

    expect(fn (): Activity => $action->execute())
        ->toThrow(InvalidArgumentException::class, 'User must implement UserContract');
<<<<<<< .merge_file_mtEOpN
<<<<<<< .merge_file_j63jiV
});
=======
})->group('ACTIVITY-LOG-INV-2');
>>>>>>> .merge_file_7gn209
=======
})->group('ACTIVITY-LOG-INV-2');
>>>>>>> .merge_file_LNUnNg

test('LogActivityAction execute accetta user null senza persistenza', function (): void {
    $action = new LogActivityAction(type: 'anonymous_event');

    expect($action->user)->toBeNull();
    expect($action->type)->toBe('anonymous_event');
});
