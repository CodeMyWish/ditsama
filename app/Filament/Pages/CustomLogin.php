<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class CustomLogin extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.custom-login';
    public static function shouldRegisterNavigation(): bool
    {
        return false; // Mengembalikan false akan menyembunyikannya dari sidebar
    }
}
