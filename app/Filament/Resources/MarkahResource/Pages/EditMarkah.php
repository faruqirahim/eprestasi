<?php

namespace App\Filament\Resources\MarkahResource\Pages;

use App\Filament\Resources\MarkahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMarkah extends EditRecord
{
    protected static string $resource = MarkahResource::class;

    protected ?string $heading = 'Sunting Rekod Prestasi Pegawai';
    protected ?string $subheading = 'Kemasukan dan pengesahan markah LNPT serta penetapan kelayakan APC mengikut Pekeliling Perkhidmatan.';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Kembali')
                ->icon('heroicon-m-arrow-left')
                ->color('gray')
                ->url(MarkahResource::getUrl('index')),
            Actions\DeleteAction::make()
                ->icon('heroicon-m-trash'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
