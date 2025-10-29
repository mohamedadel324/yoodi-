<?php

namespace App\Filament\Resources\PlanSettingResource\Pages;

use App\Filament\Resources\PlanSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlanSetting extends EditRecord
{
    protected static string $resource = PlanSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('حذف'),
        ];
    }
}
