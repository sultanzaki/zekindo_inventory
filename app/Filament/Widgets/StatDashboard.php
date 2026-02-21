<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use App\Models\Batch;
use App\Models\UsageLog;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatDashboard extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make('Total Items', Item::count())
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),

            Stat::make('Total Batches', Batch::count())
                ->chart([10, 15, 20, 3, 11, 13, 10])
                ->color('warning'),

            Stat::make('Total Usages', UsageLog::count())
                ->chart([10, 2, 12, 11, 15, 10, 5])
                ->color('danger'),

        ];
    }
}