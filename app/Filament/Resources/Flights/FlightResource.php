<?php

namespace App\Filament\Resources\Flights;

use App\Filament\Resources\Flights\Pages\CreateFlight;
use App\Filament\Resources\Flights\Pages\EditFlight;
use App\Filament\Resources\Flights\Pages\ListFlights;
use App\Filament\Resources\Flights\Schemas\FlightForm;
use App\Filament\Resources\Flights\Tables\FlightsTable;
use App\Models\Flight;
use App\ValuesObject\Target;
use App\ValuesObject\TargetStatus;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class FlightResource extends Resource
{
    protected static ?string $model = Flight::class;

    /*** @var string|null|BackedEnum */
    protected static string|null|BackedEnum $navigationIcon = 'heroicon-o-list-bullet';

    /*** @var string|null */
    protected static ?string $navigationLabel = 'Польоти';

    /*** @return int */
    public static function getNavigationSort(): int
    {
        return 2;
    }

    public static function form(Schema $schema): Schema
    {
        return FlightForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        $actions = [
            ViewAction::make()
                ->form([
                    TextInput::make('flight_number'),
                    TextInput::make('coordinates'),
                    TextInput::make('status'),
                ]),
        ];
        $bulkActions = [];
        if (auth()->user()->isPremium()) {
            $actions[] = Action::make('report')
                ->label('Звіт')
                ->icon('heroicon-o-rectangle-stack')
                ->modalHeading('Звіт за виліт')
                ->modalContent(fn($record): View => view(
                    'filament.resources.flight-resource.pages.report-flight',
                    ['record' => $record]
                ))
                ->modalSubmitAction(FALSE)
                ->modalCancelAction(FALSE);
        }

        if (isRoleAdmin()) {
            $actions[] = EditAction::make();
        }
        if (auth()->user()->isPremium()) {
            $bulkActions[] = BulkActionGroup::make([
                BulkAction::make('report-bulk')
                    ->label('Звіт')
                    ->icon('heroicon-o-rectangle-stack')
                    ->modalHeading('Звіт за вибрані польоти')
                    ->modalContent(fn($records) => view('filament.resources.flight-resource.pages.report-flight-daily', [
                        'flights' => $records,
                    ]))
                    ->modalSubmitAction(FALSE)
                    ->modalCancelActionLabel('Закрити'),
                //Tables\Actions\DeleteBulkAction::make(),
            ])->label('Дії');
        }

        return $table
            ->columns([
                TextColumn::make('position')
                    ->label('Позиція'),
                TextColumn::make('date')
                    ->label('Дата'),
                TextColumn::make('flight_number')
                    ->label('Номер'),
                TextColumn::make('time_start')
                    ->label('Зліт'),
                TextColumn::make('time_end')
                    ->label('Посадка'),
                TextColumn::make('target')
                    ->label('Ціль'),
                TextColumn::make('coordinates')
                    ->label('Координати'),
                TextColumn::make('status')
                    ->label('Статус'),
            ])->recordUrl(NULL)
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->multiple()
                    ->options(TargetStatus::getList()),
                Filter::make('by_date')
                    ->default([
                        'date' => now('Europe/Kyiv')->toDateString(),
                    ])
                    ->form([
                        DatePicker::make('date')
                            ->native(FALSE)
                            //->default(now('Europe/Kyiv')->toDateString())
                            ->displayFormat('Y-m-d')
                            ->label('Дата'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query->when(
                            $data['date'],
                            fn(Builder $query, $date) => $query->whereDate('date', $date)
                        );
                    })->indicateUsing(function (array $data) {
                        if (!$data['date']) {
                            return NULL;
                        }
                        return 'Дата: ' . Carbon::parse($data['date'])->format('Y-m-d');
                    }),
            ])
            ->actions($actions)
            ->bulkActions($bulkActions)
            ->emptyStateHeading('Записів не знайдено');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFlights::route('/'),
            'create' => CreateFlight::route('/create'),
            'edit' => EditFlight::route('/{record}/edit'),
            'report' => Pages\ReportFlight::route('/{record}/report'),
        ];
    }

    /*** @return bool */
    public static function canCreate(): bool
    {
        return isRoleAdmin() || auth()->user()->role === 'navigator';
    }
}
