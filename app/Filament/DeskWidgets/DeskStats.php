<?php

namespace App\Filament\DeskWidgets;

use App\Models\Branch;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Branches', (string) Branch::query()->count())
                ->description('Branches records')
                ->color('primary'),
        ];
    }
}
