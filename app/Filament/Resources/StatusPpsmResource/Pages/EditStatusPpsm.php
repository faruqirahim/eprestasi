<?php

namespace App\Filament\Resources\StatusPpsmResource\Pages;

use App\Filament\Resources\StatusPpsmResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStatusPpsm extends EditRecord
{
    protected static string $resource = StatusPpsmResource::class;

    protected ?string $heading = 'Kemaskini Status Persidangan PTJ';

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
