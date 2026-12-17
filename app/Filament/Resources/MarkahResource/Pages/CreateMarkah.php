<?php

namespace App\Filament\Resources\MarkahResource\Pages;

use App\Filament\Resources\MarkahResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMarkah extends CreateRecord
{
    protected static string $resource = MarkahResource::class;

    protected ?string $heading = 'Daftar Rekod Prestasi Pegawai Baru';
    protected ?string $subheading = 'Kemasukan rekod markah LNPT tahunan bagi penentuan kelayakan APC.';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
