<?php

namespace App\Filament\Resources\AuditMarkahResource\Pages;

use App\Filament\Resources\AuditMarkahResource;
use Filament\Resources\Pages\ListRecords;

class ListAuditMarkahs extends ListRecords
{
    protected static string $resource = AuditMarkahResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
