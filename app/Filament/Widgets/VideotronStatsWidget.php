<?php
namespace App\Filament\Widgets;

use App\Models\Videotron;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VideotronStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total', Videotron::count())
                ->descriptionIcon('heroicon-m-tv')->color('gray'),

            Stat::make('Online', Videotron::where('status', 'online')->count())
                ->description(Videotron::active()->count() . ' aktif tayang')
                ->descriptionIcon('heroicon-m-check-circle')->color('success'),

            Stat::make('Offline', Videotron::where('status', 'offline')->count())
                ->descriptionIcon('heroicon-m-x-circle')->color('danger'),

            Stat::make('Maintenance', Videotron::where('status', 'maintenance')->count())
                ->descriptionIcon('heroicon-m-wrench-screwdriver')->color('warning'),

            Stat::make('Ping Aktif', Videotron::where('last_ping', '>=', Carbon::now()->subMinutes(5))->count())
                ->description('Dalam 5 menit terakhir')
                ->descriptionIcon('heroicon-m-signal')->color('info'),
        ];
    }
}
