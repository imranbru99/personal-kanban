<?php

namespace App\Filament\DeskWidgets;

use App\Models\LaneCard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Lanes', (string) LaneCard::query()->count())
                ->description('Laneboard records')
                ->color('primary'),
        ];
    }
}
