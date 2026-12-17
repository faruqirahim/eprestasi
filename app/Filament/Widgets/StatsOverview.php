<?php

namespace App\Filament\Widgets;

use App\Models\KodPtj;
use App\Models\Pegawai;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $user = auth()->user();
        $isPtjAdmin = $user && $user->isPentadbirPtj() && $user->kodptj;
        $scopeKey = $isPtjAdmin ? 'ptj_' . $user->kodptj : 'all';

        $stats = Cache::remember('dashboard_stats_overview_data_' . $scopeKey, 60, function () use ($isPtjAdmin, $user) {
            if ($isPtjAdmin) {
                $markahAgg = DB::selectOne("
                    SELECT 
                        COALESCE(SUM(CASE WHEN m.calonapc = 'Y' THEN 1 ELSE 0 END), 0) as calon_apc,
                        COALESCE(AVG(CASE WHEN m.purata > 0 THEN m.purata ELSE NULL END), 0) as purata_markah
                    FROM tmarkah m
                    JOIN tpegawai p ON m.nokp = p.nokp
                    WHERE p.kodptj = ?
                ", [$user->kodptj]);

                return [
                    'totalPegawai' => Pegawai::where('kodptj', $user->kodptj)->count(),
                    'calonApc' => (int) ($markahAgg->calon_apc ?? 0),
                    'purataMarkah' => (float) ($markahAgg->purata_markah ?? 0),
                    'extraTitle' => 'Penempatan Agensi',
                    'extraValue' => $user->ptj?->ptj ?: $user->kodptj,
                    'extraDesc' => 'Pusat Tanggungjawab Semasa',
                    'extraIcon' => 'heroicon-m-building-office-2',
                ];
            }

            $markahAgg = DB::selectOne("
                SELECT 
                    COALESCE(SUM(CASE WHEN calonapc = 'Y' THEN 1 ELSE 0 END), 0) as calon_apc,
                    COALESCE(AVG(CASE WHEN purata > 0 THEN purata ELSE NULL END), 0) as purata_markah
                FROM tmarkah
            ");

            return [
                'totalPegawai' => Pegawai::count(),
                'calonApc' => (int) ($markahAgg->calon_apc ?? 0),
                'purataMarkah' => (float) ($markahAgg->purata_markah ?? 0),
                'extraTitle' => 'Pusat Tanggungjawab (PTJ)',
                'extraValue' => number_format(KodPtj::count()),
                'extraDesc' => 'Agensi & cawangan berdaftar',
                'extraIcon' => 'heroicon-m-building-office-2',
            ];
        });

        if (!is_array($stats)) {
            Cache::forget('dashboard_stats_overview_data_' . $scopeKey);
            $stats = [];
        }

        $totalPegawai = $stats['totalPegawai'];
        $calonApc = $stats['calonApc'];
        $purataMarkah = $stats['purataMarkah'];

        return [
            Stat::make('Jumlah Pegawai', number_format($totalPegawai))
                ->description($isPtjAdmin ? 'Kakitangan aktif di PTJ ini' : 'Kakitangan aktif keseluruhan')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary')
                ->chart([7, 10, 15, 18, 22, 28, 35]),

            Stat::make('Calon Layak APC', number_format($calonApc))
                ->description('Disahkan oleh Urus Setia / Panel')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('success')
                ->chart([2, 5, 8, 12, 14, 18, 20]),

            Stat::make('Purata Markah LNPT', number_format($purataMarkah, 2) . '%')
                ->description('Purata pencapaian prestasi')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($purataMarkah >= 80 ? 'success' : 'warning')
                ->chart([72, 75, 78, 81, 83, 85, 86]),

            Stat::make($stats['extraTitle'], $stats['extraValue'])
                ->description($stats['extraDesc'])
                ->descriptionIcon($stats['extraIcon'])
                ->color('info'),
        ];
    }
}
