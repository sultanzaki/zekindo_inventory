<?php

namespace App\Filament\Resources\Batches;

use App\Models\Batch;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\Batches\Pages\ListBatches;
use App\Filament\Resources\Batches\Pages\CreateBatch;
use App\Filament\Resources\Batches\Pages\EditBatch;
use UnitEnum;
use Filament\Actions\ActionGroup;
use App\Filament\Infolists\Components\UsageTimelineEntry;
use Illuminate\Support\Carbon;

use Filament\Schemas\Components\Utilities\Get;

class BatchResource extends Resource
{
    protected static ?string $model = Batch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;
    protected static ?string $navigationLabel = 'Batches';
    protected static ?string $modelLabel = 'Batch';
    protected static ?string $pluralModelLabel = 'Batches';
    protected static ?int $navigationSort = 3;
    protected static string | UnitEnum | null $navigationGroup = 'Inventory';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Batch Information')
                ->icon(Heroicon::OutlinedCircleStack)
                ->columnSpanFull()
                ->schema([

                    Select::make('item_id')
                        ->relationship('item', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('storage_id')
                        ->relationship('storage', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    TextInput::make('lot_number')
                        ->label('Lot Number')
                        ->disabled()
                        ->dehydrated()
                        ->required(),

                    TextInput::make('received_qty')
                        ->numeric()
                        ->required()
                        ->suffix(function (Get $get) {
                            $item = \App\Models\Item::find($get('item_id'));
                            return $item?->unit;
                        })
                        ->step(0.001),

                    TextInput::make('remaining_qty')
                        ->label('Remaining Qty')
                        ->numeric()
                        ->step(0.001)
                        ->disabled()
                        ->dehydrated(false)
                        ->visible(fn (string $operation) => $operation === 'edit')
                        ->suffix(function (Get $get) {
                            $item = \App\Models\Item::find($get('item_id'));
                            return $item?->unit;
                        }),

                    DatePicker::make('expiry_date')
                        ->native(false)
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

                TextColumn::make('item.name')
                    ->label('Item')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('storage.name')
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
                    })
                    ->sortable(),

                TextColumn::make('lot_number')
                    ->searchable()
                    ->badge()
                    ->color(function ($state, $record) {
                        $colors = ['primary', 'success', 'danger', 'warning', 'info', 'gray'];
                        $index = abs(crc32($record->id)) % count($colors);
                        return $colors[$index];
                    }),

                TextColumn::make('received_qty')
                    ->label('Received')
                    ->formatStateUsing(function ($state, $record) {
                        return $state . ' ' . $record->item->unit;
                    }),

                TextColumn::make('remaining_qty')
                    ->label('Remaining')
                    ->sortable()
                    ->formatStateUsing(function ($state, $record) {
                        return $state . ' ' . $record->item->unit;
                    })
                    ->color(function ($state, $record) {
                        $min = $record->item->minimum_stock;
                
                        if ($state <= 0) return 'danger';
                        if ($state <= $min) return 'warning';
                
                        return 'success';
                    })
                    ->icon(function ($state, $record) {
                        $min = $record->item->minimum_stock;
                
                        if ($state <= 0) return Heroicon::OutlinedXCircle;
                        if ($state <= $min) return Heroicon::OutlinedExclamationTriangle;
                
                        return Heroicon::OutlinedCheckCircle;
                    })
                    ->iconColor(function ($state, $record) {
                        $min = $record->item->minimum_stock;
                
                        if ($state <= 0) return 'danger';
                        if ($state <= $min) return 'warning';
                
                        return 'success';
                    })
                    ->tooltip(function ($state, $record) {
                        $min = $record->item->minimum_stock;
                
                        if ($state <= 0) return 'Out of stock';
                        if ($state <= $min) return 'Below minimum stock (' . $min . ')';
                
                        return 'Stock sufficient';
                    }),

                TextColumn::make('expiry_date')
                    ->label('Expiry')
                    ->date('d M Y')
                    ->sortable()
                
                    ->color(function ($state) {
                        if (!$state) return null;
                
                        if (now()->gt($state)) {
                            return 'danger'; // merah
                        }
                
                        if (now()->diffInDays($state, false) <= 7) {
                            return 'warning'; // kuning
                        }
                
                        return null;
                    })
                
                    ->icon(function ($state) {
                        if (!$state) return null;
                
                        if (now()->gt($state)) {
                            return Heroicon::OutlinedXCircle;
                        }
                
                        if (now()->diffInDays($state, false) <= 7) {
                            return Heroicon::OutlinedExclamationTriangle;
                        }
                
                        return Heroicon::OutlinedCheckCircle;
                    })
                
                    ->iconColor(function ($state) {
                        if (!$state) return null;
                
                        if (now()->gt($state)) return 'danger';
                        if (now()->diffInDays($state, false) <= 7) return 'warning';
                
                        return 'success';
                    })
                
                    ->tooltip(function ($state) {
                        if (!$state) return 'No expiry date';
                
                        if (now()->gt($state)) return 'Expired';
                        if (now()->diffInDays($state, false) <= 7) return 'Expiring soon';
                
                        return 'Safe';
                    }),

                TextColumn::make('created_at')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('item')
                    ->relationship('item', 'name')
                    ->searchable(),

                SelectFilter::make('storage')
                    ->relationship('storage', 'name')
                    ->searchable(),

                Filter::make('expired')
                    ->query(fn ($query) => $query->whereDate('expiry_date', '<', now())),
            ])
            ->recordUrl(null)
            ->actions([
                ActionGroup::make([
                    ViewAction::make()
                        ->infolist([
                            \Filament\Schemas\Components\Section::make('Batch Information')
                                ->icon(Heroicon::OutlinedQrCode)
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('item.name')
                                        ->label('Item')
                                        ->weight('semibold')
                                        ->columnSpanFull(),

                                    \Filament\Infolists\Components\TextEntry::make('lot_number')
                                        ->label('Lot Number')
                                        ->badge()
                                        ->color('grey'),

                                    \Filament\Infolists\Components\TextEntry::make('storage.name')
                                        ->label('Storage')
                                        ->badge()
                                        ->color('grey'),
                                ])
                                ->columns(2),

                            \Filament\Schemas\Components\Section::make('Stock Summary')
                                ->icon(Heroicon::OutlinedChartBar)
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('received_qty')
                                        ->label('Received Qty')
                                        ->formatStateUsing(fn ($state, $record) => $state . ' ' . $record->item->unit),

                                        \Filament\Infolists\Components\TextEntry::make('remaining_qty')
                                        ->label('Remaining Qty')
                                        ->formatStateUsing(fn ($state, $record) => $state . ' ' . $record->item->unit)
                                        ->color(function ($state, $record) {
                                            $min = $record->item->minimum_stock;
                                    
                                            if ($state <= 0) return 'danger';
                                            if ($state <= $min) return 'warning';
                                    
                                            return 'success';
                                        })
                                        ->icon(function ($state, $record) {
                                            $min = $record->item->minimum_stock;
                                    
                                            if ($state <= 0) return Heroicon::OutlinedXCircle;
                                            if ($state <= $min) return Heroicon::OutlinedExclamationTriangle;
                                    
                                            return Heroicon::OutlinedCheckCircle;
                                        })
                                        ->iconColor(function ($state, $record) {
                                            $min = $record->item->minimum_stock;
                                    
                                            if ($state <= 0) return 'danger';
                                            if ($state <= $min) return 'warning';
                                    
                                            return 'success';
                                        })
                                        ->tooltip(function ($state, $record) {
                                            $min = $record->item->minimum_stock;
                                    
                                            if ($state <= 0) return 'Out of stock';
                                            if ($state <= $min) return 'Below minimum stock (' . $min . ')';
                                    
                                            return 'Stock sufficient';
                                        }),
                                    
                                    \Filament\Infolists\Components\TextEntry::make('expiry_date')
                                        ->label('Expiry Date')
                                        ->date('d M Y')
                                        ->color(function ($state) {
                                            if (!$state) return null;
                                    
                                            if (now()->gt($state)) return 'danger';
                                            if (now()->diffInDays($state, false) <= 7) return 'warning';
                                    
                                            return 'success';
                                        })
                                        ->icon(function ($state) {
                                            if (!$state) return null;
                                    
                                            if (now()->gt($state)) return Heroicon::OutlinedXCircle;
                                            if (now()->diffInDays($state, false) <= 7) return Heroicon::OutlinedExclamationTriangle;
                                    
                                            return Heroicon::OutlinedCheckCircle;
                                        })
                                        ->iconColor(function ($state) {
                                            if (!$state) return null;
                                    
                                            if (now()->gt($state)) return 'danger';
                                            if (now()->diffInDays($state, false) <= 7) return 'warning';
                                    
                                            return 'success';
                                        })
                                        ->tooltip(function ($state) {
                                            if (!$state) return 'No expiry date';
                                    
                                            if (now()->gt($state)) return 'Expired';
                                            if (now()->diffInDays($state, false) <= 7) return 'Expiring soon';
                                    
                                            return 'Safe';
                                        }),
                                ])
                                ->columns(3),

                            \Filament\Schemas\Components\Section::make('Usage Timeline')
                                ->schema([
                                    UsageTimelineEntry::make('usages')
                                        ->label('')
                                        ->columnSpanFull(),
                                ]),
                        ])
                        ->modalHeading(fn ($record) => 'Batch: ' . $record->lot_number)
                        ->modalWidth('full'),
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

    public static function getPages(): array
    {
        return [
            'index' => ListBatches::route('/'),
            'create' => CreateBatch::route('/create'),
            'edit' => EditBatch::route('/{record}/edit'),
        ];
    }
}
