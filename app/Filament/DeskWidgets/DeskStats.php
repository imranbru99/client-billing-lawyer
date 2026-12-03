<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientBillingLawyerRecord;
use App\Models\ClientBillingLawyerParty;
use App\Models\ClientBillingLawyerCash;
use App\Models\ClientBillingLawyerCrew;
use App\Models\ClientBillingLawyerSupply;
use App\Models\ClientBillingLawyerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Client Billing Lawyer', (string) ClientBillingLawyerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Client Billing Lawyer', (string) ClientBillingLawyerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live party rows')->color('primary'),            Stat::make('Money · Harborgate', (string) ClientBillingLawyerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Kathmandu', (string) ClientBillingLawyerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Client Billing Lawyer', (string) ClientBillingLawyerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Harborgate', (string) ClientBillingLawyerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live diary rows')->color('primary'),
        ];
    }
}
