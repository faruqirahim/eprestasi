<?php

namespace App\Filament\Resources\PegawaiResource\Pages;

use App\Filament\Resources\PegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPegawais extends ListRecords
{
    protected static string $resource = PegawaiResource::class;

    protected ?string $heading = 'Direktori Profil Pegawai & Kakitangan';
    protected ?string $subheading = 'Pangkalan data maklumat kakitangan, skim perkhidmatan, dan penempatan Pusat Tanggungjawab (PTJ).';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Daftar Pegawai Baru')
                ->icon('heroicon-m-user-plus'),
        ];
    }
}
