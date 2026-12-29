<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Activity\Models\Snapshot;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\Xot\Filament\Traits\ReadOnlyResourceTrait;

/**
 * Resource snapshot event-sourcing: form/table/pages via XotBase auto-discovery.
 */
class SnapshotResource extends XotBaseResource
{
    use ReadOnlyResourceTrait;

    protected static ?string $model = Snapshot::class;

    /** Le righe non dicono a quale gestore appartengono: le vede solo il super-admin, nemmeno `activity::admin`. */
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(parent::getEloquentQuery());
    }

    /**
     * Registro in sola lettura (snapshot degli aggregati): niente creazione, i record nascono dall'applicazione.
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    #[\Override]
    public static function canCreate(): bool
    {
        return false;
    }

    /**
     * Niente modifica, neanche in finestra: un registro modificabile non è più una prova di cosa è successo.
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    #[\Override]
    public static function canEdit(Model $record): bool
    {
        return false;
    }
}
