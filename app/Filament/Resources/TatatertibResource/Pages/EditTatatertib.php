<?php

namespace App\Filament\Resources\TatatertibResource\Pages;

use App\Filament\Resources\TatatertibResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTatatertib extends EditRecord
{
    protected static string $resource = TatatertibResource::class;

    protected ?string $heading = 'Kemaskini Status Prosiding Tatatertib';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
