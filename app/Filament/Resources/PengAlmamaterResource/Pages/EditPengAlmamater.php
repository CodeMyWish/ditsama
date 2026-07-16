<?php

namespace App\Filament\Resources\PengAlmamaterResource\Pages;

use App\Filament\Resources\PengAlmamaterResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPengAlmamater extends EditRecord
{
    protected static string $resource = PengAlmamaterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
