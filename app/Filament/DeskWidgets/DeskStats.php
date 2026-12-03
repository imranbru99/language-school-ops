<?php

namespace App\Filament\DeskWidgets;

use App\Models\LanguageSchoolOpsRecord;
use App\Models\LanguageSchoolOpsParty;
use App\Models\LanguageSchoolOpsCash;
use App\Models\LanguageSchoolOpsCrew;
use App\Models\LanguageSchoolOpsSupply;
use App\Models\LanguageSchoolOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Language School', (string) LanguageSchoolOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Language School', (string) LanguageSchoolOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Riverhall', (string) LanguageSchoolOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Johannesburg', (string) LanguageSchoolOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Language School', (string) LanguageSchoolOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Riverhall', (string) LanguageSchoolOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
