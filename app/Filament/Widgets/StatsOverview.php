<?php

namespace App\Filament\Widgets;

use App\Models\Admin;
use App\Models\Payment;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('مجموع المستخدمين', User::count()),
            Stat::make('مجموع الإداريين', Admin::count()),
            Stat::make(' مجموع الاشتراكات المدفوعة' , Payment::count()),
        ];
    }
}
