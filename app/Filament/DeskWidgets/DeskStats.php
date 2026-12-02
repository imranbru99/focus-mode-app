<?php

namespace App\Filament\DeskWidgets;

use App\Models\FocusBlock;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Focus', (string) FocusBlock::query()->count())
                ->description('Onefocus records')
                ->color('primary'),
        ];
    }
}
