<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicWhiteLabelRecord;
use App\Models\ClinicWhiteLabelParty;
use App\Models\ClinicWhiteLabelCash;
use App\Models\ClinicWhiteLabelCrew;
use App\Models\ClinicWhiteLabelSupply;
use App\Models\ClinicWhiteLabelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic White Label', (string) ClinicWhiteLabelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic White Label', (string) ClinicWhiteLabelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live party rows')->color('primary'),            Stat::make('Money · Beaconandco', (string) ClinicWhiteLabelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Austin', (string) ClinicWhiteLabelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic White Label', (string) ClinicWhiteLabelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beaconandco', (string) ClinicWhiteLabelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live diary rows')->color('primary'),
        ];
    }
}
