<?php

namespace App\Filament\Resources\KodPtjResource\Pages;

use App\Filament\Resources\KodPtjResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKodPtj extends EditRecord
{
    protected static string $resource = KodPtjResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
