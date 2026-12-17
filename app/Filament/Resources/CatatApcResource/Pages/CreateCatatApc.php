<?php

namespace App\Filament\Resources\CatatApcResource\Pages;

use App\Filament\Resources\CatatApcResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCatatApc extends CreateRecord
{
    protected static string $resource = CatatApcResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
