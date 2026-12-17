<?php

namespace App\Filament\Resources\TatatertibResource\Pages;

use App\Filament\Resources\TatatertibResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTatatertib extends CreateRecord
{
    protected static string $resource = TatatertibResource::class;

    protected ?string $heading = 'Daftar Prosiding Tatatertib Pegawai';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
