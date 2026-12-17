<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DemografiJantinaChart extends ChartWidget
{
    protected static ?string $heading = 'Demografi Kakitangan Mengikut Jantina';
    protected static ?int $sort = 5;
    protected static ?string $maxHeight = '280px';
    protected int | string | array $columnSpan = [
        'default' => 'full',
        'md' => 1,
        'xl' => 1,
    ];

    protected function getData(): array
    {
        $user = auth()->user();
        $isPtjAdmin = $user && $user->isPentadbirPtj() && $user->kodptj;
        $scopeKey = $isPtjAdmin ? 'ptj_' . $user->kodptj : 'all';

        $data = Cache::remember('dashboard_demografi_jantina_' . $scopeKey, 60, function () use ($isPtjAdmin, $user) {
            $query = DB::table('tpegawai')
                ->where(function ($q) {
                    $q->whereNull('flag_bersara')->orWhere('flag_bersara', 0);
                });

            if ($isPtjAdmin) {
                $query->where('kodptj', $user->kodptj);
            }

            $row = $query->select(
                DB::raw('COALESCE(SUM(CASE WHEN jantina = "L" THEN 1 ELSE 0 END), 0) as lelaki'),
                DB::raw('COALESCE(SUM(CASE WHEN jantina = "P" THEN 1 ELSE 0 END), 0) as perempuan')
            )->first();

            return [
                'lelaki' => (int) ($row->lelaki ?? 0),
                'perempuan' => (int) ($row->perempuan ?? 0),
            ];
        });

        if (!is_array($data)) {
            Cache::forget('dashboard_demografi_jantina_' . $scopeKey);
            $data = ['lelaki' => 0, 'perempuan' => 0];
        }

        $lelaki = (int) ($data['lelaki'] ?? 0);
        $perempuan = (int) ($data['perempuan'] ?? 0);

        return [
            'datasets' => [
                [
                    'label' => 'Bilangan Kakitangan',
                    'data' => [$perempuan, $lelaki],
                    'backgroundColor' => [
                        '#ec4899', // Pink / Perempuan
                        '#3b82f6', // Blue / Lelaki
                    ],
                    'hoverOffset' => 6,
                ],
            ],
            'labels' => [
                "Perempuan ({$perempuan} orang)",
                "Lelaki ({$lelaki} orang)",
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'x' => [
                    'display' => false,
                ],
                'y' => [
                    'display' => false,
                ],
            ],
            'maintainAspectRatio' => false,
            'cutout' => '65%',
        ];
    }
}
