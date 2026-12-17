<?php

namespace App\Filament\Resources\HartaPegawaiResource\Pages;

use App\Filament\Resources\HartaPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHartaPegawai extends EditRecord
{
    protected static string $resource = HartaPegawaiResource::class;

    protected ?string $heading = 'Kemaskini Tarikh Pengisytiharan Harta';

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
