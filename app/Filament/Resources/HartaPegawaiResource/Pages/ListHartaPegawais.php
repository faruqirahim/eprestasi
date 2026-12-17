<?php

namespace App\Filament\Resources\HartaPegawaiResource\Pages;

use App\Filament\Resources\HartaPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHartaPegawais extends ListRecords
{
    protected static string $resource = HartaPegawaiResource::class;

    protected ?string $heading = 'Rekod Pengisytiharan Harta Pegawai';
    protected ?string $subheading = 'Pemantauan tarikh sah laku pengisytiharan harta 5 tahun mengikut Surat Pekeliling Perkhidmatan Bil. 3/2002.';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Daftar Tarikh Isytihar')
                ->icon('heroicon-m-plus'),
        ];
    }
}
