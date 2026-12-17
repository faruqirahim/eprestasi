<?php

namespace App\Filament\Resources\KodPtjResource\Pages;

use App\Filament\Resources\KodPtjResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKodPtjs extends ListRecords
{
    protected static string $resource = KodPtjResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
