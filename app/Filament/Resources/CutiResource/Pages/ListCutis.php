<?php

namespace App\Filament\Resources\CutiResource\Pages;

use App\Filament\Resources\CutiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCutis extends ListRecords
{
    protected static string $resource = CutiResource::class;

    protected ?string $heading = 'Rekod Cuti Pegawai';
    protected ?string $subheading = 'Perekodan cuti panjang, cuti belajar, dan cuti tanpa gaji yang mempengaruhi penilaian LNPT kakitangan.';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Daftar Rekod Cuti')
                ->icon('heroicon-m-plus'),
        ];
    }
}
