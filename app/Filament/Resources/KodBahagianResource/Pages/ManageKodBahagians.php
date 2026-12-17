<?php

namespace App\Filament\Resources\KodBahagianResource\Pages;

use App\Filament\Resources\KodBahagianResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageKodBahagians extends ManageRecords
{
    protected static string $resource = KodBahagianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Bahagian Baharu')
                ->icon('heroicon-m-plus-circle')
                ->slideOver(),
        ];
    }
}
