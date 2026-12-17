<?php

namespace App\Filament\Widgets;

use App\Models\TahunApc;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TrendPrestasiChart extends ChartWidget
{
    protected static ?string $heading = 'Trend Prestasi Purata LNPT Merentas Tahun';
    protected static ?int $sort = 3;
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

        $data = Cache::remember('dashboard_trend_prestasi_data_' . $scopeKey, 60, function () use ($isPtjAdmin, $user) {
            $query = DB::table('tmarkah')
                ->join('ttahunapc', 'tmarkah.tahunnilai', '=', 'ttahunapc.id')
                ->where('tmarkah.purata', '>', 0);

            if ($isPtjAdmin) {
                $query->join('tpegawai', 'tmarkah.nokp', '=', 'tpegawai.nokp')
                      ->where('tpegawai.kodptj', $user->kodptj);
            }

            $rows = $query->select(
                'ttahunapc.tahunnilai as tahun',
                DB::raw('round(avg(tmarkah.purata), 2) as purata'),
                DB::raw('count(tmarkah.id) as jumlah_pegawai')
            )
            ->groupBy('ttahunapc.tahunnilai')
            ->orderBy('ttahunapc.tahunnilai', 'asc')
            ->get();

            return $rows->map(fn ($r) => [
                'tahun' => (string) $r->tahun,
                'purata' => (float) $r->purata,
                'jumlah_pegawai' => (int) $r->jumlah_pegawai,
            ])->toArray();
        });

        if (!is_array($data)) {
            Cache::forget('dashboard_trend_prestasi_data_' . $scopeKey);
            $data = [];
        }

        $labels = [];
        $purataData = [];

        foreach ($data as $item) {
            if (!is_array($item)) continue;
            $labels[] = 'Tahun ' . $item['tahun'];
            $purataData[] = (float) $item['purata'];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Purata Markah LNPT (%)',
                    'data' => $purataData,
                    'borderColor' => '#3b82f6', // Blue
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointBackgroundColor' => '#2563eb',
                    'pointBorderColor' => '#ffffff',
                    'pointRadius' => 5,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'min' => 70,
                    'max' => 100,
                    'ticks' => [
                        'stepSize' => 5,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'maintainAspectRatio' => false,
        ];
    }
}
