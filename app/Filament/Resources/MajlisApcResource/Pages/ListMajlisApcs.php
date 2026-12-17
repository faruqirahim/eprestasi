<?php

namespace App\Filament\Resources\MajlisApcResource\Pages;

use App\Filament\Resources\MajlisApcResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMajlisApcs extends ListRecords
{
    protected static string $resource = MajlisApcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Daftar Jadual Sidang / Majlis')
                ->icon('heroicon-m-plus'),
        ];
    }
}
