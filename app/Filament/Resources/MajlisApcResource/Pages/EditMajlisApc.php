<?php

namespace App\Filament\Resources\MajlisApcResource\Pages;

use App\Filament\Resources\MajlisApcResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMajlisApc extends EditRecord
{
    protected static string $resource = MajlisApcResource::class;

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
