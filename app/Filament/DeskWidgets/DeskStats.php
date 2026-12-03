<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeeklySalonReviewRecord;
use App\Models\WeeklySalonReviewParty;
use App\Models\WeeklySalonReviewCash;
use App\Models\WeeklySalonReviewCrew;
use App\Models\WeeklySalonReviewSupply;
use App\Models\WeeklySalonReviewDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Weekly Salon Review', (string) WeeklySalonReviewRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Weekly Salon Review', (string) WeeklySalonReviewParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Northloft', (string) WeeklySalonReviewCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) WeeklySalonReviewCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Weekly Salon Review', (string) WeeklySalonReviewSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northloft', (string) WeeklySalonReviewDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
