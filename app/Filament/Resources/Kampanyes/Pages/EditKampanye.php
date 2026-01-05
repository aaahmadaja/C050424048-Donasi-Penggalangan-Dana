<?php

namespace App\Filament\Resources\Kampanyes\Pages;

use App\Filament\Resources\Kampanyes\KampanyeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKampanye extends EditRecord
{
    protected static string $resource = KampanyeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
