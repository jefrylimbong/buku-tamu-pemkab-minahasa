<?php

namespace App\Filament\Resources\Guests\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GuestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('opd_id')
                    ->label('Tujuan Instansi / OPD')
                    ->relationship('opd', 'name')
                    ->required()
                    ->default(fn () => auth()->user()?->opd_id)
                    ->disabled(fn () => auth()->user()?->isOpdAdmin())
                    ->dehydrated(true)
                    ->helperText('Super Admin dapat memilih instansi tujuan, Admin OPD hanya dapat mencatat tamu untuk instansinya sendiri.'),
                TextInput::make('name')
                    ->label('Nama Tamu')
                    ->required()
                    ->maxLength(255),
                TextInput::make('institution')
                    ->label('Asal Instansi / Lembaga')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Nomor Telepon / HP')
                    ->tel()
                    ->maxLength(20),
                TextInput::make('meet_with')
                    ->label('Menemui (Nama Pejabat / Staf)')
                    ->maxLength(255),
                Textarea::make('purpose')
                    ->label('Keperluan / Tujuan Kunjungan')
                    ->required()
                    ->columnSpanFull()
                    ->rows(3),
                Textarea::make('notes')
                    ->label('Catatan Tambahan')
                    ->columnSpanFull()
                    ->rows(2),
            ]);
    }
}
