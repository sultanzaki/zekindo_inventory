<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Batch;

class ExpireWidget extends Widget
{
    protected string $view = 'filament.widgets.expire-widget';

    protected int | string | array $columnSpan = 1;

    protected static ?int $sort = 1;

    public function getExpiredBatches()
    {
        return Batch::with(['item', 'storage'])
            ->whereDate('expiry_date', '<', now())
            ->where('remaining_qty', '>', 0)
            ->orderBy('expiry_date', 'asc')
            ->get();
    }

    public function getNearExpiryBatches()
    {
        return Batch::with(['item', 'storage'])
            ->whereDate('expiry_date', '>=', now())
            ->whereDate('expiry_date', '<=', now()->addDays(7))
            ->where('remaining_qty', '>', 0)
            ->orderBy('expiry_date', 'asc')
            ->get();
    }
}
