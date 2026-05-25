<?php

namespace App\Filament\Resources\Guests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GuestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Tanggal & Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Tamu')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('institution')
                    ->label('Asal Instansi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('opd.name')
                    ->label('Tujuan Instansi / OPD')
                    ->searchable()
                    ->sortable()
                    ->hidden(fn () => auth()->user()?->isOpdAdmin()),
                TextColumn::make('meet_with')
                    ->label('Menemui')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('purpose')
                    ->label('Keperluan')
                    ->limit(30)
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('phone')
                    ->label('No. Telepon / HP')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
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
