<?php

namespace App\Filament\Resources\Items;

use App\Models\Item;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\Items\Pages\ListItems;
use App\Filament\Resources\Items\Pages\CreateItem;
use App\Filament\Resources\Items\Pages\EditItem;
use UnitEnum;
use Filament\Actions\ActionGroup;
use Illuminate\Support\Str;

class ItemResource extends Resource
{
    protected static ?string $model = Item::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;
    protected static ?string $navigationLabel = 'Items';
    protected static ?string $modelLabel = 'Item';
    protected static ?string $pluralModelLabel = 'Items';
    protected static ?int $navigationSort = 2;
    protected static string | UnitEnum | null $navigationGroup = 'Inventory';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Item Information')
                ->columnSpanFull()
                ->schema([

                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    Select::make('category')
                        ->options([
                            'chemical' => 'Chemical',
                            'consumable' => 'Consumable',
                            'glassware' => 'Glassware',
                        ])
                        ->required()
                        ->native(false),

                    Select::make('unit')
                        ->options([
                            'g' => 'Gram (g)',
                            'ml' => 'Milliliter (mL)',
                            'pcs' => 'Pieces (pcs)',
                        ])
                        ->required()
                        ->native(false),

                    TextInput::make('minimum_stock')
                        ->numeric()
                        ->nullable()
                        ->step(0.001),

                    Select::make('default_storage_id')
                        ->label('Storage')
                        ->relationship('defaultStorage', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable(),
                ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('rowNumber')
                    ->label('#')
                    ->state(function ($record, $livewire) {
                        return ($livewire->getTableRecords()->firstItem() ?? 0)
                            + $livewire->getTableRecords()->search(fn ($r) => $r->id === $record->id);
                    })
                    ->width('1%')
                    ->alignCenter()
                    ->color('gray'),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('category')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => ucfirst($state ?? ''))
                    ->color(fn (string $state): string => match ($state) {
                        'chemical'   => 'danger',   // merah
                        'consumable' => 'warning',  // kuning
                        'glassware'   => 'info',     // biru
                        default       => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('unit'),

                TextColumn::make('minimum_stock'),

                TextColumn::make('defaultStorage.name')
                    ->label('Storage')
                    ->badge()
                    ->color(function (?string $state) {

                        if (!$state) return 'gray';

                        $colors = [
                            'primary',
                            'success',
                            'danger',
                            'warning',
                            'info',
                            'gray',
                        ];

                        $index = abs(crc32($state)) % count($colors);

                        return $colors[$index];
                    }),

                TextColumn::make('created_at')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->options([
                        'chemical' => 'Chemical',
                        'consumable' => 'Consumable',
                        'glassware' => 'Glassware',
                    ]),
            ])
            ->recordUrl(null)
            ->actions([
                ActionGroup::make([
                    ViewAction::make()
                        ->infolist([
                            \Filament\Schemas\Components\Section::make('Item Information')
                                ->icon(Heroicon::OutlinedBeaker)
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('name')
                                        ->label('Item Name')
                                        ->weight('semibold')
                                        ->columnSpanFull(),

                                    \Filament\Infolists\Components\TextEntry::make('category')
                                        ->label('Category')
                                        ->badge(),

                                    \Filament\Infolists\Components\TextEntry::make('unit')
                                        ->label('Unit'),
                                ])
                                ->columns(2),

                            \Filament\Schemas\Components\Section::make('Stock & Storage')
                                ->icon(Heroicon::OutlinedArchiveBox)
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('minimum_stock')
                                        ->label('Minimum Stock')
                                        ->numeric(),

                                    \Filament\Infolists\Components\TextEntry::make('defaultStorage.name')
                                        ->label('Default Storage')
                                        ->badge()
                                        ->color('info'),
                                ])
                                ->columns(2),

                            \Filament\Schemas\Components\Section::make('Timestamps')
                                ->icon(Heroicon::OutlinedClock)
                                ->collapsed()
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('created_at')
                                        ->label('Created At')
                                        ->dateTime('d M Y, H:i'),

                                    \Filament\Infolists\Components\TextEntry::make('updated_at')
                                        ->label('Last Updated')
                                        ->dateTime('d M Y, H:i'),
                                ])
                                ->columns(2),
                        ])
                        ->modalHeading(fn ($record) => $record->name)
                        ->modalWidth('full'),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getWidgets(): array
    {
        return [
            \App\Filament\Resources\Items\Widgets\ItemOverview::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListItems::route('/'),
            'create' => CreateItem::route('/create'),
            'edit' => EditItem::route('/{record}/edit'),
        ];
    }
}