<?php

namespace App\Filament\Resources\TatatertibResource\Pages;

use App\Filament\Resources\TatatertibResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTatatertibs extends ListRecords
{
    protected static string $resource = TatatertibResource::class;

    protected ?string $heading = 'Rekod Integriti & Tindakan Tatatertib';
    protected ?string $subheading = 'Perekodan prosiding tatatertib kakitangan berasaskan Peraturan-Peraturan Pegawai Awam 1993 bagi tapisan kelayakan APC.';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Daftar Rekod Tatatertib')
                ->icon('heroicon-m-plus'),
        ];
    }
}
