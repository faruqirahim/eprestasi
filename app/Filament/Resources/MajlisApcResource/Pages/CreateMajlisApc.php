<?php

namespace App\Filament\Resources\MajlisApcResource\Pages;

use App\Filament\Resources\MajlisApcResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMajlisApc extends CreateRecord
{
    protected static string $resource = MajlisApcResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
