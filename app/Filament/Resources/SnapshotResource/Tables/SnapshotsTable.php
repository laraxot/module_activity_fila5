<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\SnapshotResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\Activity\Models\Snapshot;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

use function Safe\json_encode;

/**
 * Snapshot table configuration.
 *
 * @see Modules/Activity/Models/Snapshot
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
class SnapshotsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Snapshot>
     */
    protected static string $model = Snapshot::class;

    /**
     * @return array<string, Column>
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'aggregate_uuid' => TextColumn::make('aggregate_uuid')->searchable()->sortable()->copyable(),
            'aggregate_version' => TextColumn::make('aggregate_version')->numeric()->sortable(),
            'state' => TextColumn::make('state')
                ->state(static fn (Snapshot $record): string => json_encode($record->state, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                ->limit(100)
                ->wrap()
                ->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->toggleable()->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'aggregate_uuid' => SelectFilter::make('aggregate_uuid')
                ->label(__('activity::snapshots.filters.aggregate_uuid.label'))
                ->searchable()
                ->getSearchResultsUsing(fn (string $search): array => (new Snapshot)->newQuery()
                    ->where('aggregate_uuid', 'like', "%{$search}%")
                    ->distinct()
                    ->orderBy('aggregate_uuid')
                    ->limit(50)
                    ->pluck('aggregate_uuid', 'aggregate_uuid')
                    ->all())
                ->getOptionLabelUsing(fn (string $value): string => $value),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('activity::snapshots.table.empty_heading'))
            ->emptyStateDescription(__('activity::snapshots.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
