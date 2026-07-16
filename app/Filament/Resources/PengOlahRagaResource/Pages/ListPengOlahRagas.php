<?php

namespace App\Filament\Resources\PengOlahRagaResource\Pages;

use App\Filament\Resources\PengOlahRagaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPengOlahRagas extends ListRecords
{
    protected static string $resource = PengOlahRagaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
