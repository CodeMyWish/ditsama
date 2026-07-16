<?php

namespace App\Filament\Resources\PengOlahRagaResource\Pages;

use App\Filament\Resources\PengOlahRagaResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPengOlahRaga extends ViewRecord
{
    protected static string $resource = PengOlahRagaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
