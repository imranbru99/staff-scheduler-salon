<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffSchedulerSalonRecord;
use App\Models\StaffSchedulerSalonParty;
use App\Models\StaffSchedulerSalonCash;
use App\Models\StaffSchedulerSalonCrew;
use App\Models\StaffSchedulerSalonSupply;
use App\Models\StaffSchedulerSalonDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Scheduler Salon', (string) StaffSchedulerSalonRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Scheduler Salon', (string) StaffSchedulerSalonParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Hearthfield', (string) StaffSchedulerSalonCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) StaffSchedulerSalonCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Scheduler Salon', (string) StaffSchedulerSalonSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Hearthfield', (string) StaffSchedulerSalonDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
