<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalNotificationRecord;
use App\Models\ProfessionalNotificationParty;
use App\Models\ProfessionalNotificationCash;
use App\Models\ProfessionalNotificationCrew;
use App\Models\ProfessionalNotificationSupply;
use App\Models\ProfessionalNotificationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Notification', (string) ProfessionalNotificationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Notification', (string) ProfessionalNotificationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Oakgate', (string) ProfessionalNotificationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) ProfessionalNotificationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Notification', (string) ProfessionalNotificationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Oakgate', (string) ProfessionalNotificationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
