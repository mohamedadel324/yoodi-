<?php

namespace App\Filament\Resources\UserSubscribeResource\Pages;

use App\Filament\Resources\UserSubscribeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUserSubscribes extends ListRecords
{
    protected static string $resource = UserSubscribeResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
