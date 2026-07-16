<?php

namespace App\Filament\Resources\VideotronResource\Pages;

use App\Filament\Resources\VideotronResource;
use App\Filament\Resources\VideotronRequestsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVideotrons extends ListRecords
{
    protected static string $resource = VideotronResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('requestVideo')
                ->label('Request')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('primary')
                ->url(VideotronRequestsResource::getUrl('index')),

            Actions\CreateAction::make()
                ->label('New Videotron'),
        ];
    }
}
