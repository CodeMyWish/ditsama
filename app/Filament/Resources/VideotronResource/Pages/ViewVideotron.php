<?php

namespace App\Filament\Resources\VideotronResource\Pages;

use App\Filament\Resources\VideotronResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewVideotron extends ViewRecord
{
    protected static string $resource = VideotronResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
