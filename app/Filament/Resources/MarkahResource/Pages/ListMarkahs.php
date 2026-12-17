<?php

namespace App\Filament\Resources\MarkahResource\Pages;

use App\Filament\Resources\MarkahResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMarkahs extends ListRecords
{
    protected static string $resource = MarkahResource::class;

    protected ?string $heading = 'Pengurusan Markah LNPT & Calon APC';
    protected ?string $subheading = 'Senarai rekod prestasi pegawai perkhidmatan awam dan status saringan kelayakan Anugerah Perkhidmatan Cemerlang.';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Rekod Prestasi')
                ->icon('heroicon-m-plus'),
        ];
    }
}
