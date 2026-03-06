<?php

namespace App\Filament\Resources\Ammunitions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AmmunitionsTable
{
    public static function configure(Table $table): Table
    {
        $actions = [];
        if (isRoleAdmin()) {
            $actions[] = EditAction::make();
        }
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Назва'),
            ])
            ->filters([
            ])
            ->actions($actions)
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
//        return $table
//            ->columns([
//                //
//            ])
//            ->filters([
//                //
//            ])
//            ->recordActions([
//                EditAction::make(),
//            ])
//            ->toolbarActions([
//                BulkActionGroup::make([
//                    DeleteBulkAction::make(),
//                ]),
//            ]);
    }
}
