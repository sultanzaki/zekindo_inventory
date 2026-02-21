<?php

namespace App\Filament\Resources\Storages;

use App\Filament\Resources\Storages\Pages\CreateStorage;
use App\Filament\Resources\Storages\Pages\EditStorage;
use App\Filament\Resources\Storages\Pages\ListStorages;
use App\Models\Storage;
use BackedEnum;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteBulkAction;
use UnitEnum;
use Filament\Actions\ActionGroup;

class StorageResource extends Resource
{
    protected static ?string $model = Storage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;
    protected static ?string $navigationLabel = 'Storages';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?string $modelLabel = 'Storage';
    protected static ?string $pluralModelLabel = 'Storages';
    protected static string | UnitEnum | null $navigationGroup = 'Inventory';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Storage Information')
                ->description('Primary details about this storage location.')
                ->icon(Heroicon::OutlinedArchiveBox)
                ->columnSpanFull()
                ->schema([
                    TextInput::make('name')
                        ->label('Storage Name')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('e.g. Main Warehouse')
                        ->prefixIcon(Heroicon::OutlinedTag)
                        ->helperText('A unique name to identify this storage location.'),
                ]),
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
                    ->label('Storage Name')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->sortable()
                    ->since()
                    ->tooltip(fn ($record) => $record->created_at?->format('d M Y, H:i')),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->sortable()
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->tooltip(fn ($record) => $record->updated_at?->format('d M Y, H:i')),
            ])
            ->filters([
                Filter::make('created_today')
                    ->label('Created Today')
                    ->query(fn ($query) => $query->whereDate('created_at', today())),
            ])
            ->recordUrl(null)
            ->actions([
                ActionGroup::make([
                    ViewAction::make()
                        ->infolist([
                            \Filament\Schemas\Components\Section::make('Storage Information')
                                ->icon(Heroicon::OutlinedArchiveBox)
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('name')
                                        ->label('Storage Name')
                                        ->weight('semibold')
                                        ->copyable()
                                        ->copyMessage('Copied!'),
                                ]),
            
                            \Filament\Schemas\Components\Section::make('Timestamps')
                                ->icon(Heroicon::OutlinedClock)
                                ->columns(2)
                                ->collapsed()
                                ->schema([
                                    \Filament\Infolists\Components\TextEntry::make('created_at')
                                        ->label('Created At')
                                        ->dateTime('d M Y, H:i'),
            
                                    \Filament\Infolists\Components\TextEntry::make('updated_at')
                                        ->label('Last Updated')
                                        ->dateTime('d M Y, H:i'),
                                ]),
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
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100])
            ->emptyStateIcon(Heroicon::OutlinedArchiveBox)
            ->emptyStateHeading('No storages found')
            ->emptyStateDescription('Create your first storage to start managing warehouse locations.')
            ->emptyStateActions([
                \Filament\Actions\CreateAction::make()
                    ->label('Add Storage')
                    ->icon(Heroicon::OutlinedPlus),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStorages::route('/'),
            'create' => CreateStorage::route('/create'),
            'edit' => EditStorage::route('/{record}/edit'),
        ];
    }
}