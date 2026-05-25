<?php

namespace App\Filament\Resources\Opds\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OpdForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('code')
                    ->required(),
                TextInput::make('address'),
                TextInput::make('phone')
                    ->tel(),
            ]);
    }
}
