<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\ActivityResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Lang;
use Modules\Activity\Models\Activity;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

use function Safe\json_encode;

/**
 * Colonne della lista Activity: audit trail completo (subject/causer/properties) senza label hardcoded.
 */
class ActivitiesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Activity>
     */
    protected static string $model = Activity::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'description' => TextColumn::make('description')->searchable()->wrap()->limit(100),
            'event' => TextColumn::make('event')
                ->badge()
                ->color(static fn (?string $state): string => self::eventColor($state))
                ->formatStateUsing(static fn (string $state): string => self::eventLabel($state))
                ->searchable()
                ->sortable(),
            'log_name' => TextColumn::make('log_name')->searchable()->sortable(),
            'subject_type' => TextColumn::make('subject_type')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'subject_id' => TextColumn::make('subject_id')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'causer_type' => TextColumn::make('causer_type')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'causer_id' => TextColumn::make('causer_id')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'properties' => TextColumn::make('properties')
                ->state(static fn (Activity $record): string => json_encode(
                    $record->properties,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                ))
                ->limit(100)
                ->wrap()
                ->toggleable(isToggledHiddenByDefault: true),
            'batch_uuid' => TextColumn::make('batch_uuid')->limit(30)->copyable()->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    public static function eventColor(?string $event): string
    {
        return match ($event) {
            'created' => 'success',
            'deleted' => 'danger',
            'updated', 'restored' => 'info',
            default => 'gray',
        };
    }

    /** Nome dell'evento tradotto; quelli scritti dal codice dei moduli, senza traduzione, restano come sono. */
    public static function eventLabel(string $event): string
    {
        $key = 'activity::activities.events.'.$event;

        return Lang::has($key) ? trans_string($key) : $event;
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('activity::activities.table.empty_heading'))
            ->emptyStateDescription(__('activity::activities.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'log_name' => SelectFilter::make('log_name')
                ->label(__('activity::activities.filters.log_name.label'))
                ->options(static fn (): array => Activity::query()->distinct()->whereNotNull('log_name')->orderBy('log_name')->pluck('log_name', 'log_name')->toArray())
                ->multiple(),
            'event' => SelectFilter::make('event')
                ->label(__('activity::activities.filters.event.label'))
                ->options(static fn (): array => Activity::query()->distinct()->whereNotNull('event')->orderBy('event')->pluck('event')->mapWithKeys(static fn (mixed $event): array => is_string($event) ? [$event => self::eventLabel($event)] : [])->all())
                ->multiple(),
        ];
    }
}
