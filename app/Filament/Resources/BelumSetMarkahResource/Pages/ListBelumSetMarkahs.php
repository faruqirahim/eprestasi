<?php

namespace App\Filament\Resources\BelumSetMarkahResource\Pages;

use App\Filament\Resources\BelumSetMarkahResource;
use Filament\Resources\Pages\ListRecords;

class ListBelumSetMarkahs extends ListRecords
{
    protected static string $resource = BelumSetMarkahResource::class;

    protected ?string $heading = 'Senarai Pegawai Belum Set Markah LNPT';
    protected ?string $subheading = 'Kakitangan aktif yang belum menerima penilaian prestasi tahunan mengikut Pusat Tanggungjawab (PTJ).';
}
