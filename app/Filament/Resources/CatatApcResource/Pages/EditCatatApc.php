<?php

namespace App\Filament\Resources\CatatApcResource\Pages;

use App\Filament\Resources\CatatApcResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCatatApc extends EditRecord
{
    protected static string $resource = CatatApcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
