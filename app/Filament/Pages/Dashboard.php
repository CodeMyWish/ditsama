<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;


class Dashboard extends BaseDashboard

{
    protected static ?string $navigationGroup = 'Beranda';
     protected static ?string $title = 'Beranda';
    public function getTitle(): string
    {
        return 'Beranda';
    }
    // public static function shouldRegisterNavigation(): bool
    // {
    //     return false; // Mengembalikan false akan menyembunyikannya dari sidebar
    // }
}
