<?php

namespace App\Filament\Resources\HartaPegawaiResource\Pages;

use App\Filament\Resources\HartaPegawaiResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHartaPegawai extends CreateRecord
{
    protected static string $resource = HartaPegawaiResource::class;

    protected ?string $heading = 'Daftar Pengisytiharan Harta Pegawai';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
