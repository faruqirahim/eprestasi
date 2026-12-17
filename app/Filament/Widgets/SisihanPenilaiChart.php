<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SisihanPenilaiChart extends ChartWidget
{
    protected static ?string $heading = 'Analisa Ketekalan Penilai (Sisihan Markah PPP vs PPK)';
    protected static ?int $sort = 4;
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

        $data = Cache::remember('dashboard_sisihan_penilai_' . $scopeKey, 60, function () use ($isPtjAdmin, $user) {
            $query = DB::table('tmarkah')
                ->whereNotNull('markahp1')
                ->whereNotNull('markahp2')
                ->where('purata', '>', 0);

            if ($isPtjAdmin) {
                $query->join('tpegawai', 'tmarkah.nokp', '=', 'tpegawai.nokp')
                      ->where('tpegawai.kodptj', $user->kodptj);
            }

            $row = $query->select(
                DB::raw('COALESCE(SUM(CASE WHEN abs(markahp1 - markahp2) < 3 THEN 1 ELSE 0 END), 0) as sepakat'),
                DB::raw('COALESCE(SUM(CASE WHEN abs(markahp1 - markahp2) >= 3 AND abs(markahp1 - markahp2) < 10 THEN 1 ELSE 0 END), 0) as sederhana'),
                DB::raw('COALESCE(SUM(CASE WHEN abs(markahp1 - markahp2) >= 10 THEN 1 ELSE 0 END), 0) as ketara')
            )->first();

            return [
                'sepakat' => (int) ($row->sepakat ?? 0),
                'sederhana' => (int) ($row->sederhana ?? 0),
                'ketara' => (int) ($row->ketara ?? 0),
            ];
        });

        if (!is_array($data)) {
            Cache::forget('dashboard_sisihan_penilai_' . $scopeKey);
            $data = ['sepakat' => 0, 'sederhana' => 0, 'ketara' => 0];
        }

        $sepakat = (int) ($data['sepakat'] ?? 0);
        $sederhana = (int) ($data['sederhana'] ?? 0);
        $ketara = (int) ($data['ketara'] ?? 0);

        return [
            'datasets' => [
                [
                    'label' => 'Bilangan Rekod Penilaian',
                    'data' => [$sepakat, $sederhana, $ketara],
                    'backgroundColor' => [
                        '#10b981', // Emerald / Sepakat (< 3%)
                        '#f59e0b', // Amber / Sederhana (3% - 9%)
                        '#ef4444', // Red / Sisihan Ketara (>= 10%)
                    ],
                ],
            ],
            'labels' => [
                "Sepakat (< 3% sisihan): {$sepakat}",
                "Sederhana (3% - 9% sisihan): {$sederhana}",
                "Sisihan Ketara (>= 10%): {$ketara}",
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
                ],
            ],
            'maintainAspectRatio' => false,
        ];
    }
}
