<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailInventoryManagerRecord;
use App\Models\RetailInventoryManagerParty;
use App\Models\RetailInventoryManagerCash;
use App\Models\RetailInventoryManagerCrew;
use App\Models\RetailInventoryManagerSupply;
use App\Models\RetailInventoryManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Inventory Manager', (string) RetailInventoryManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Inventory Manager', (string) RetailInventoryManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live party rows')->color('primary'),            Stat::make('Money · Northlane', (string) RetailInventoryManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dhaka', (string) RetailInventoryManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Inventory Manager', (string) RetailInventoryManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northlane', (string) RetailInventoryManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live diary rows')->color('primary'),
        ];
    }
}
