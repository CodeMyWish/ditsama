<?php

namespace App\Filament\Widgets;

use App\Models\DataMahasiswa;
use App\Models\PengAlmamater;
use App\Models\PengOlahRaga;
use Filament\Widgets\ChartWidget;

class FakultasChart extends ChartWidget
{
    protected static ?string $heading = 'Statistik Pengambilan Per Fakultas';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $fakultasList = [
            'FMIPA','SITH','SF','FITB','SBM',
            'FTTM','FTI','STEI','FTMD','FTSL','FSRD','SAPPK'
        ];

        $total = $orSudah = $orBelum = $alSudah = $alBelum = [];

        foreach ($fakultasList as $f) {
            $nims      = DataMahasiswa::where('fakultas', $f)->pluck('nim');
            $tot       = $nims->count();
            $or        = PengOlahRaga::whereIn('nim', $nims)->count();
            $al        = PengAlmamater::whereIn('nim', $nims)->count();

            $total[]   = $tot;
            $orSudah[] = $or;
            $orBelum[] = $tot - $or;
            $alSudah[] = $al;
            $alBelum[] = $tot - $al;
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Total Mahasiswa',
                    'data'            => $total,
                    'backgroundColor' => 'rgba(59,130,246,0.85)',
                    'borderColor'     => '#2563eb',
                    'borderWidth'     => 1.5,
                    'borderRadius'    => 5,
                ],
                [
                    'label'           => 'Sudah Ambil Olah Raga',
                    'data'            => $orSudah,
                    'backgroundColor' => 'rgba(34,197,94,0.85)',
                    'borderColor'     => '#16a34a',
                    'borderWidth'     => 1.5,
                    'borderRadius'    => 5,
                ],
                [
                    'label'           => 'Belum Ambil Olah Raga',
                    'data'            => $orBelum,
                    'backgroundColor' => 'rgba(239,68,68,0.85)',
                    'borderColor'     => '#dc2626',
                    'borderWidth'     => 1.5,
                    'borderRadius'    => 5,
                ],
                [
                    'label'           => 'Sudah Ambil Almamater',
                    'data'            => $alSudah,
                    'backgroundColor' => 'rgba(245,158,11,0.85)',
                    'borderColor'     => '#d97706',
                    'borderWidth'     => 1.5,
                    'borderRadius'    => 5,
                ],
                [
                    'label'           => 'Belum Ambil Almamater',
                    'data'            => $alBelum,
                    'backgroundColor' => 'rgba(168,85,247,0.85)',
                    'borderColor'     => '#9333ea',
                    'borderWidth'     => 1.5,
                    'borderRadius'    => 5,
                ],
            ],
            'labels' => $fakultasList,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display'  => true,
                    'position' => 'top',
                    'labels'   => [
                        'usePointStyle' => true,
                        'pointStyle'    => 'rectRounded',
                        'padding'       => 20,
                    ],
                ],
                'tooltip' => [
                    'enabled'       => true,
                    'cornerRadius'  => 8,
                    'padding'       => 12,
                ],
            ],
            'scales' => [
                'x' => [
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'grid'        => ['color' => 'rgba(148,163,184,0.15)'],
                    'ticks'       => ['stepSize' => 10],
                ],
            ],
            'responsive'          => true,
            'maintainAspectRatio' => false,
        ];
    }
}
