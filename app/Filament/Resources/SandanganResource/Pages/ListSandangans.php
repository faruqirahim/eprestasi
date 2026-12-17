<?php

namespace App\Filament\Resources\SandanganResource\Pages;

use App\Filament\Resources\SandanganResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSandangans extends ListRecords
{
    protected static string $resource = SandanganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Rekod Sandangan')
                ->icon('heroicon-m-plus'),
        ];
    }
}
