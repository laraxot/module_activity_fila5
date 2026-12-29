<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\StoredEventResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\Activity\Models\StoredEvent;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Colonne StoredEvent: aggregate + ViewColumn dedicata per event_properties.
 */
class StoredEventsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<StoredEvent>
     */
    protected static string $model = StoredEvent::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        $eventPropertiesView = 'activity::filament.tables.columns.event-properties';

        return [
            'event_class' => TextColumn::make('event_class')->searchable()->sortable()->wrap(),
            'event_properties' => ViewColumn::make('event_properties')->view($eventPropertiesView),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'aggregate_uuid' => TextColumn::make('aggregate_uuid')->searchable()->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'aggregate_version' => TextColumn::make('aggregate_version')->numeric()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'event_version' => TextColumn::make('event_version')->numeric()->sortable()->toggleable(isToggledHiddenByDefault: true),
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
            'event_class' => SelectFilter::make('event_class')
                ->label(__('activity::stored_events.filters.event_class.label'))
                ->options(static fn (): array => StoredEvent::query()->distinct()->whereNotNull('event_class')->orderBy('event_class')->pluck('event_class', 'event_class')->toArray())
                ->multiple(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('activity::stored_events.table.empty_heading'))
            ->emptyStateDescription(__('activity::stored_events.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
