<?php

namespace App\Filament\Resources\SandanganResource\Pages;

use App\Filament\Resources\SandanganResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSandangan extends CreateRecord
{
    protected static string $resource = SandanganResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
