<?php

namespace App\Filament\Resources\PlanSettingResource\Pages;

use App\Filament\Resources\PlanSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlanSettings extends ListRecords
{
    protected static string $resource = PlanSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make()
            //     ->label('إضافة إعدادات جديدة'),
        ];
    }
}
