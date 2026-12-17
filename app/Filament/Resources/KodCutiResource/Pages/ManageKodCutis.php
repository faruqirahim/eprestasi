<?php

namespace App\Filament\Resources\KodCutiResource\Pages;

use App\Filament\Resources\KodCutiResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageKodCutis extends ManageRecords
{
    protected static string $resource = KodCutiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Jenis Cuti')
                ->icon('heroicon-m-plus-circle')
                ->slideOver(),
        ];
    }
}
