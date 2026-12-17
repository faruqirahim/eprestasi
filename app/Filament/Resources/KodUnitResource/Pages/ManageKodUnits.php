<?php

namespace App\Filament\Resources\KodUnitResource\Pages;

use App\Filament\Resources\KodUnitResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageKodUnits extends ManageRecords
{
    protected static string $resource = KodUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Unit Baharu')
                ->icon('heroicon-m-plus-circle')
                ->slideOver(),
        ];
    }
}
