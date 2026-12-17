<?php

namespace App\Filament\Resources\SandanganResource\Pages;

use App\Filament\Resources\SandanganResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSandangan extends EditRecord
{
    protected static string $resource = SandanganResource::class;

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
