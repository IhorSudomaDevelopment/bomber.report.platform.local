<?php

namespace App\Filament\Resources\Flights\Schemas;

use App\ValuesObject\Target;
use App\ValuesObject\TargetStatus;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class FlightForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('position')
                    ->label('Позиція')
                    ->required(),
                TextInput::make('flight_number')
                    ->label('Номер')
                    ->required(),
                TextInput::make('date')
                    ->label('Дата')
                    ->default(now('Europe/Kyiv')->format('Y-m-d'))
                    ->required(),
                Fieldset::make('Час польоту')
                    ->schema([
                        TextInput::make('time_start')
                            ->label('Зліт')
                            ->required(),
                        TextInput::make('time_end')
                            ->label('Посадка')
                            ->required(),
                    ]),
                Select::make('target')
                    ->label('Ціль')
                    ->required()
                    ->options(Target::getList()),
                Textarea::make('coordinates')
                    ->label('Координати (MGRS)')
                    ->required(),
                Select::make('status')
                    ->label('Статус по цілі')
                    ->required()
                    ->options(TargetStatus::getList()),
                TextInput::make('personnel_200')
                    ->label('200')
                    ->default(0),
                TextInput::make('personnel_300')
                    ->label('300')
                    ->default(0),
                Fieldset::make('БК')
                    ->schema([
                        Repeater::make('ammunition_items')
                            ->hiddenLabel()
                            ->schema([
                                Fieldset::make('')
                                    ->hiddenLabel()
                                    ->schema([
                                        Select::make('ammunition')
                                            ->label('Назва')
                                            ->required()
                                            ->options(ammunitionController()->getTitleList()),
                                        TextInput::make('quantity')
                                            ->label('Кількість')
                                            ->required()
                                            ->default(1),
                                    ]),
                            ])
                            ->addActionLabel('Додати')
                            ->columnSpanFull()
                            ->collapsible(),
                    ]),
            ]);
    }
}
