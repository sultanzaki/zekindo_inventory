<?php

namespace App\Filament\Resources\UsageLogs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class UsageLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('item_id')
                    ->required(),
                TextInput::make('batch_id'),
                TextInput::make('qty')
                    ->required()
                    ->numeric(),
                Textarea::make('purpose')
                    ->columnSpanFull(),
                TextInput::make('storage_id'),
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
