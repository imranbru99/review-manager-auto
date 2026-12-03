<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReviewManagerAutoRecord;
use App\Models\ReviewManagerAutoParty;
use App\Models\ReviewManagerAutoCash;
use App\Models\ReviewManagerAutoCrew;
use App\Models\ReviewManagerAutoSupply;
use App\Models\ReviewManagerAutoDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Review Manager Auto', (string) ReviewManagerAutoRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Review Manager Auto', (string) ReviewManagerAutoParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live party rows')->color('primary'),            Stat::make('Money · Goldenbarn', (string) ReviewManagerAutoCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Shanghai', (string) ReviewManagerAutoCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Review Manager Auto', (string) ReviewManagerAutoSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Goldenbarn', (string) ReviewManagerAutoDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live diary rows')->color('primary'),
        ];
    }
}
