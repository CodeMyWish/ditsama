<?php

namespace App\Filament\Resources\PengAlmamaterResource\Pages;

use App\Filament\Resources\PengAlmamaterResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPengAlmamaters extends ListRecords
{
    protected static string $resource = PengAlmamaterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
