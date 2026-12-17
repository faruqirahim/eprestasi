<?php

namespace App\Filament\Resources\TahunApcResource\Pages;

use App\Filament\Resources\TahunApcResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTahunApcs extends ListRecords
{
    protected static string $resource = TahunApcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
