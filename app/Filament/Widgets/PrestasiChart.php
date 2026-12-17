<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PrestasiChart extends ChartWidget
{
    protected static ?string $heading = 'Taburan Pencapaian Markah LNPT';
    protected static ?int $sort = 2;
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

        $counts = Cache::remember('dashboard_prestasi_chart_data_' . $scopeKey, 60, function () use ($isPtjAdmin, $user) {
            if ($isPtjAdmin) {
                $row = DB::selectOne("
                    SELECT 
                        COALESCE(SUM(CASE WHEN m.purata >= 85 THEN 1 ELSE 0 END), 0) as cemerlang,
                        COALESCE(SUM(CASE WHEN m.purata >= 75 AND m.purata < 85 THEN 1 ELSE 0 END), 0) as baik,
                        COALESCE(SUM(CASE WHEN m.purata >= 65 AND m.purata < 75 THEN 1 ELSE 0 END), 0) as memuaskan,
                        COALESCE(SUM(CASE WHEN m.purata > 0 AND m.purata < 65 THEN 1 ELSE 0 END), 0) as kurang,
                        COALESCE(SUM(CASE WHEN m.purata <= 0 OR m.purata IS NULL THEN 1 ELSE 0 END), 0) as tiada
                    FROM tmarkah m
                    JOIN tpegawai p ON m.nokp = p.nokp
                    WHERE p.kodptj = ?
                ", [$user->kodptj]);
            } else {
                $row = DB::selectOne("
                    SELECT 
                        COALESCE(SUM(CASE WHEN purata >= 85 THEN 1 ELSE 0 END), 0) as cemerlang,
                        COALESCE(SUM(CASE WHEN purata >= 75 AND purata < 85 THEN 1 ELSE 0 END), 0) as baik,
                        COALESCE(SUM(CASE WHEN purata >= 65 AND purata < 75 THEN 1 ELSE 0 END), 0) as memuaskan,
                        COALESCE(SUM(CASE WHEN purata > 0 AND purata < 65 THEN 1 ELSE 0 END), 0) as kurang,
                        COALESCE(SUM(CASE WHEN purata <= 0 OR purata IS NULL THEN 1 ELSE 0 END), 0) as tiada
                    FROM tmarkah
                ");
            }

            return [
                'cemerlang' => (int) ($row->cemerlang ?? 0),
                'baik' => (int) ($row->baik ?? 0),
                'memuaskan' => (int) ($row->memuaskan ?? 0),
                'kurang' => (int) ($row->kurang ?? 0),
                'tiada' => (int) ($row->tiada ?? 0),
            ];
        });

        if (!is_array($counts)) {
            Cache::forget('dashboard_prestasi_chart_data_' . $scopeKey);
            $counts = [
                'cemerlang' => 0,
                'baik' => 0,
                'memuaskan' => 0,
                'kurang' => 0,
                'tiada' => 0,
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Bilangan Kakitangan',
                    'data' => [
                        $counts['cemerlang'] ?? 0,
                        $counts['baik'] ?? 0,
                        $counts['memuaskan'] ?? 0,
                        $counts['kurang'] ?? 0,
                        $counts['tiada'] ?? 0,
                    ],
                    'backgroundColor' => [
                        '#10b981', // Emerald / Cemerlang
                        '#3b82f6', // Blue / Baik
                        '#f59e0b', // Amber / Memuaskan
                        '#ef4444', // Red / Rendah
                        '#94a3b8', // Gray / Belum ada markah
                    ],
                ],
            ],
            'labels' => [
                'Cemerlang (>= 85%)',
                'Baik (75% - 84.99%)',
                'Memuaskan (65% - 74.99%)',
                'Kurang Memuaskan (< 65%)',
                'Belum Ada Markah',
            ],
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
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(226, 232, 240, 0.5)',
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'borderRadius' => 8,
            'maintainAspectRatio' => false,
        ];
    }
}
