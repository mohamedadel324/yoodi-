<?php

namespace App\Filament\Resources\OrderMealResource\Pages;

use App\Filament\Resources\OrderMealResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrderMeal extends EditRecord
{
    protected static string $resource = OrderMealResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
