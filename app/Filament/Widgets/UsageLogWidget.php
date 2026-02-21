<?php

namespace App\Filament\Widgets;

use App\Models\UsageLog;
use Filament\Widgets\Widget;

class UsageLogWidget extends Widget
{
    protected string $view = 'filament.widgets.usage-log-widget';

    protected int | string | array $columnSpan = 1;

    public function getRecentUsages()
    {
        return UsageLog::with(['item', 'storage', 'user', 'batch'])
            ->latest()
            ->take(5)
            ->get();
    }
}