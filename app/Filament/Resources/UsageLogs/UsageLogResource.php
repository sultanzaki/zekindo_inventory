<?php

namespace App\Filament\Resources\UsageLogs;

use App\Models\UsageLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Support\Facades\Auth;

use App\Filament\Resources\UsageLogs\Pages\ListUsageLogs;
use App\Filament\Resources\UsageLogs\Pages\CreateUsageLog;
use App\Filament\Resources\UsageLogs\Pages\EditUsageLog;

use UnitEnum;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Actions\ActionGroup;

class UsageLogResource extends Resource
{
    protected static ?string $model = UsageLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static ?string $navigationLabel = 'Usage Logs';
    protected static ?string $modelLabel = 'Usage Log';
    protected static ?string $pluralModelLabel = 'Usage Logs';
    protected static ?int $navigationSort = 4;
    protected static string | UnitEnum | null $navigationGroup = 'Inventory';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Usage Information')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->schema([

                    Select::make('item_id')
                        ->relationship('item', 'name')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->reactive(),

                    Select::make('batch_id')
                        ->label('Batch')
                        ->options(function (Get $get) {
                    
                            $itemId = $get('item_id');
                            if (!$itemId) return [];
                    
                            return \App\Models\Batch::with('item')
                                ->where('item_id', $itemId)
                                ->where('remaining_qty', '>', 0)
                                ->get()
                                ->mapWithKeys(function ($batch) {
                    
                                    $unit = $batch->item->unit ?? '';
                    
                                    return [
                                        $batch->id =>
                                            "{$batch->lot_number} (Available Stock: {$batch->remaining_qty} {$unit})"
                                    ];
                                });
                        })
                        ->searchable()
                        ->reactive()
                        ->required(),

                    Select::make('storage_id')
                        ->relationship('storage', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),

                    TextInput::make('qty')
                        ->numeric()
                        ->required()
                        ->step(0.001)
                        ->suffix(function (Get $get) {
                            $item = \App\Models\Item::find($get('item_id'));
                            return $item?->unit;
                        })
                        ->helperText(function (Get $get) {
                    
                            $batchId = $get('batch_id');
                            if (!$batchId) return '';
                    
                            $batch = \App\Models\Batch::with('item')->find($batchId);
                            if (!$batch) return null;
                    
                            return "Available Stock: {$batch->remaining_qty} {$batch->item->unit}";
                        }),

                    Textarea::make('purpose')
                        ->required()
                        ->rows(3),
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

                TextColumn::make('batch.lot_number')
                    ->label('Batch')
                    ->badge()
                    ->color(function ($state, $record) {
                        $colors = ['primary', 'success', 'danger', 'warning', 'info', 'gray'];
                        $index = abs(crc32($record->batch_id)) % count($colors);
                        return $colors[$index];
                    }),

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
                    }),

                TextColumn::make('qty')
                    ->label('Used Qty')
                    ->formatStateUsing(function ($state, $record) {
                        return $state . ' ' . $record->item->unit;
                    }),

                TextColumn::make('purpose')
                    ->limit(40),

                TextColumn::make('user.name')
                    ->label('User'),

                TextColumn::make('created_at')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('item')
                    ->relationship('item', 'name'),

                SelectFilter::make('storage')
                    ->relationship('storage', 'name'),
            ])
            ->recordUrl(null)
            ->actions([
                ActionGroup::make([
                    ViewAction::make()
                        ->infolist([
                            \Filament\Schemas\Components\Section::make('Usage Detail')
                                ->icon(Heroicon::OutlinedClipboardDocumentList)
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('item.name')
                                        ->label('Item')
                                        ->weight('semibold')
                                        ->columnSpanFull(),

                                    \Filament\Infolists\Components\TextEntry::make('qty')
                                        ->label('Used Quantity')
                                        ->formatStateUsing(fn ($state, $record) => $state . ' ' . $record->item->unit),

                                    \Filament\Infolists\Components\TextEntry::make('purpose')
                                        ->label('Purpose')
                                        ->columnSpanFull(),
                                ])
                                ->columns(2),

                            \Filament\Schemas\Components\Section::make('Batch & Storage')
                                ->icon(Heroicon::OutlinedArchiveBox)
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('batch.lot_number')
                                        ->label('Batch / Lot Number')
                                        ->badge(),

                                    \Filament\Infolists\Components\TextEntry::make('storage.name')
                                        ->label('Storage')
                                        ->badge()
                                        ->color('info'),
                                ])
                                ->columns(2),

                            \Filament\Schemas\Components\Section::make('Recorded By')
                                ->icon(Heroicon::OutlinedUserCircle)
                                ->collapsed()
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('user.name')
                                        ->label('User'),

                                    \Filament\Infolists\Components\TextEntry::make('created_at')
                                        ->label('Recorded At')
                                        ->dateTime('d M Y, H:i'),

                                    \Filament\Infolists\Components\TextEntry::make('updated_at')
                                        ->label('Last Updated')
                                        ->dateTime('d M Y, H:i'),
                                ])
                                ->columns(2),
                        ])
                        ->modalHeading(fn ($record) => $record->item?->name . ' — Usage Detail')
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

    public static function getPages(): array
    {
        return [
            'index' => ListUsageLogs::route('/'),
            'create' => CreateUsageLog::route('/create'),
            'edit' => EditUsageLog::route('/{record}/edit'),
        ];
    }
}