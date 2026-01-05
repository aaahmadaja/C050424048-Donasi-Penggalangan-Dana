<?php

namespace App\Filament\Resources\Kampanyes\Pages;

use App\Filament\Resources\Kampanyes\KampanyeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKampanyes extends ListRecords
{
    protected static string $resource = KampanyeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
