<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('username')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create')
                    ->maxLength(255),
                Select::make('role')
                    ->options([
                        'super_admin' => 'Admin Kabupaten (Super Admin)',
                        'opd_admin' => 'Admin OPD / Instansi',
                    ])
                    ->required()
                    ->default('opd_admin')
                    ->live(),
                Select::make('opd_id')
                    ->label('Instansi / OPD')
                    ->relationship('opd', 'name')
                    ->required(fn ($get) => $get('role') === 'opd_admin')
                    ->helperText('Wajib diisi jika peran pengguna adalah Admin OPD/Instansi.'),
            ]);
    }
}
