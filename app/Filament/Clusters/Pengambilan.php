<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class Pengambilan extends Cluster
{
    protected static ?string $navigationGroup = 'Data Mahasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?int $navigationSort = 2;
    public static function shouldRegisterNavigation(): bool
    {
        return false; // Mengembalikan false akan menyembunyikannya dari sidebar
    }


}

