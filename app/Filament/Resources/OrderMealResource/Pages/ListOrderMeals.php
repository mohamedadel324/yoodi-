<?php

namespace App\Filament\Resources\OrderMealResource\Pages;

use App\Filament\Resources\OrderMealResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOrderMeals extends ListRecords
{
    protected static string $resource = OrderMealResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
