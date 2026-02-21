<?php

namespace App\Filament\Resources\Storages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StorageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('name')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
