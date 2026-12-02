<?php

namespace App\Filament\DeskWidgets;

use App\Models\SkyNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Sky', (string) SkyNote::query()->count())
                ->description('Skyline records')
                ->color('primary'),
        ];
    }
}
