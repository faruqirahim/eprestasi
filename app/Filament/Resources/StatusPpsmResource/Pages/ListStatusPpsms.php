<?php

namespace App\Filament\Resources\StatusPpsmResource\Pages;

use App\Filament\Resources\StatusPpsmResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStatusPpsms extends ListRecords
{
    protected static string $resource = StatusPpsmResource::class;

    protected ?string $heading = 'Status Persidangan PPSM & Kawalan Kuota APC';
    protected ?string $subheading = 'Pemantauan status persidangan Panel Pembangunan Sumber Manusia dan kuota 8% APC mengikut Pusat Tanggungjawab.';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Daftar Status PTJ')
                ->icon('heroicon-m-plus'),
        ];
    }
}
