<?php

namespace App\Filament\Resources\Services\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                ImageColumn::make('images')
                    ->label('Rasm')
                    ->getStateUsing(fn ($record) => collect($record->images)->first())
                    ->disk('public')
                    ->height(60)
                    ->width(80),
                TextColumn::make('name.ru')
                    ->label('Nomi (RU)')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name.uz')
                    ->label('Nomi (UZ)')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Yaratildi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
