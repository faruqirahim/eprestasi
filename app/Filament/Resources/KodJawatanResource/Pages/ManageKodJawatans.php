<?php

namespace App\Filament\Resources\KodJawatanResource\Pages;

use App\Filament\Resources\KodJawatanResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageKodJawatans extends ManageRecords
{
    protected static string $resource = KodJawatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Jawatan Baharu')
                ->icon('heroicon-m-plus-circle')
                ->slideOver(),
        ];
    }
}
