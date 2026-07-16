<?php

namespace App\Filament\Resources\PengOlahRagaResource\Pages;

use App\Filament\Resources\PengOlahRagaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPengOlahRaga extends EditRecord
{
    protected static string $resource = PengOlahRagaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
