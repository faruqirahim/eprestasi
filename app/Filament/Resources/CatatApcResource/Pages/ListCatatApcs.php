<?php

namespace App\Filament\Resources\CatatApcResource\Pages;

use App\Filament\Resources\CatatApcResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCatatApcs extends ListRecords
{
    protected static string $resource = CatatApcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Rekod Asas Pertimbangan')
                ->icon('heroicon-m-plus'),
        ];
    }
}
