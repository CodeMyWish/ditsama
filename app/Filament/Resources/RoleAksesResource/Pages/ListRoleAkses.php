<?php

namespace App\Filament\Resources\RoleAksesResource\Pages;

use App\Filament\Resources\RoleAksesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRoleAkses extends ListRecords
{
    protected static string $resource = RoleAksesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
