<?php

namespace App\Filament\Resources\Items\Widgets;

use App\Models\Item;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ItemOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Chemicals', 
                Item::where('category', 'chemical')->count()
            )
                ->color('danger'),

            Stat::make('Total Consumables', 
                Item::where('category', 'consumable')->count()
            )
                ->color('warning'),

            Stat::make('Total Glassware', 
                Item::where('category', 'glassware')->count()
            )
                ->color('info'),
        ];
    }
}