<?php

namespace App\Filament\DeskWidgets;

use App\Models\FoodBusinessControlPanelRecord;
use App\Models\FoodBusinessControlPanelParty;
use App\Models\FoodBusinessControlPanelCash;
use App\Models\FoodBusinessControlPanelCrew;
use App\Models\FoodBusinessControlPanelSupply;
use App\Models\FoodBusinessControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Food Business Control Panel', (string) FoodBusinessControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Food Business Control Panel', (string) FoodBusinessControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowdesk', (string) FoodBusinessControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) FoodBusinessControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Food Business Control Panel', (string) FoodBusinessControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowdesk', (string) FoodBusinessControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
