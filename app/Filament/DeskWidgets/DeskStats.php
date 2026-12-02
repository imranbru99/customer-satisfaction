<?php

namespace App\Filament\DeskWidgets;

use App\Models\SatScore;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Satisfaction', (string) SatScore::query()->count())
                ->description('Scorecard records')
                ->color('primary'),
        ];
    }
}
