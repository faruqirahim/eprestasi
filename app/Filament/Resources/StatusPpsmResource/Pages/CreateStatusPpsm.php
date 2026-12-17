<?php

namespace App\Filament\Resources\StatusPpsmResource\Pages;

use App\Filament\Resources\StatusPpsmResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStatusPpsm extends CreateRecord
{
    protected static string $resource = StatusPpsmResource::class;

    protected ?string $heading = 'Daftar Status Persidangan PTJ';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
