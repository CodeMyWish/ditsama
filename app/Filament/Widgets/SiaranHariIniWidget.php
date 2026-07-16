<?php

namespace App\Filament\Widgets;

use App\Models\Videotron;
use Filament\Widgets\Widget;

class SiaranHariIniWidget extends Widget
{
    protected static string $view = 'filament.widgets.siaran-hari-ini';
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    public function getViewData(): array
    {
        $videos = Videotron::where('is_active', true)
            ->where('status', 'online')
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->orderBy('playlist_order')
            ->get();

        return [
            'videos' => $videos,
            'mode'   => $videos->first()?->mode ?? 'none',
        ];
    }
}
