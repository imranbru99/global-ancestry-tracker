<?php

namespace App\Filament\DeskWidgets;

use App\Models\CultureEntry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Lineage', (string) CultureEntry::query()->count())
                ->description('Global Ancestry Tracker records')
                ->color('primary'),
        ];
    }
}
