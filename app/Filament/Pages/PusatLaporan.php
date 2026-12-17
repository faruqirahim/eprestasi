<?php

namespace App\Filament\Pages;

use App\Models\KodPtj;
use App\Models\Markah;
use App\Models\TahunApc;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class PusatLaporan extends Page
{
    use WithPagination;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationGroup = 'Laporan & Cetakan Rasmi';
    protected static ?string $navigationLabel = 'Pusat Laporan & Statistik';
    protected static ?string $title = 'Pusat Laporan Prestasi & Mesyuarat PPSM';
    protected static ?int $navigationSort = 1;

    public ?int $selectedTahun = null;
    public ?string $selectedPtj = 'all';
    public string $jenisLaporan = 'calon_apc';
    public int $perPage = 25;

    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia() || $user->isPentadbirPtj());
    }

    public function mount(): void
    {
        $latestTahun = TahunApc::orderBy('id', 'desc')->first();
        $this->selectedTahun = $latestTahun?->id;

        $user = auth()->user();
        if ($user && $user->isPentadbirPtj() && $user->kodptj) {
            $this->selectedPtj = $user->kodptj;
        }
    }

    public function updated($property): void
    {
        if (in_array($property, ['selectedTahun', 'selectedPtj', 'jenisLaporan', 'perPage'])) {
            $this->resetPage();
        }
    }

    public function getLaporanDataProperty()
    {
        $user = auth()->user();
        $isPtj = $user && $user->isPentadbirPtj() && $user->kodptj;
        $ptj = $isPtj ? $user->kodptj : ($this->selectedPtj !== 'all' ? $this->selectedPtj : null);

        if ($this->jenisLaporan === 'ringkasan_ptj') {
            $query = KodPtj::query()
                ->withCount([
                    'pegawai as total_pegawai' => function ($q) {
                        $q->where(function ($sub) {
                            $sub->whereNull('flag_bersara')->orWhere('flag_bersara', 0);
                        });
                    },
                ]);

            if ($ptj) {
                $query->where('kodptj', $ptj);
            }

            return $query->get()->map(function ($p) {
                $kuota = (int) floor(($p->total_pegawai ?? 0) * 0.08);
                $markahQuery = DB::table('tmarkah')
                    ->join('tpegawai', 'tmarkah.nokp', '=', 'tpegawai.nokp')
                    ->where('tpegawai.kodptj', $p->kodptj);

                if ($this->selectedTahun) {
                    $markahQuery->where('tmarkah.tahunnilai', $this->selectedTahun);
                }

                $calonApc = (clone $markahQuery)->where('tmarkah.calonapc', 'Y')->count();
                $cemerlang = (clone $markahQuery)->where('tmarkah.purata', '>=', 85)->count();
                $purata = (clone $markahQuery)->where('tmarkah.purata', '>', 0)->avg('tmarkah.purata');

                return [
                    'ptj' => $p->ptj,
                    'kodptj' => $p->kodptj,
                    'total_pegawai' => $p->total_pegawai,
                    'kuota_8' => $kuota,
                    'cemerlang' => $cemerlang,
                    'calon_apc' => $calonApc,
                    'baki_kuota' => max(0, $kuota - $calonApc),
                    'purata_markah' => round((float) $purata, 2),
                ];
            });
        }

        $query = Markah::query()
            ->with(['pegawai.ptj', 'tahun', 'pegawai.sandanganTerkini.jawatan'])
            ->whereNotNull('purata');

        if ($this->selectedTahun) {
            $query->where('tahunnilai', $this->selectedTahun);
        }

        if ($ptj) {
            $query->whereHas('pegawai', fn ($q) => $q->where('kodptj', $ptj));
        }

        if ($this->jenisLaporan === 'calon_apc') {
            $query->where('calonapc', 'Y');
        } elseif ($this->jenisLaporan === 'cemerlang') {
            $query->where('purata', '>=', 85);
        } elseif ($this->jenisLaporan === 'rendah') {
            $query->where('purata', '<', 65)->where('purata', '>', 0);
        }

        return $query->orderBy('purata', 'desc')->paginate($this->perPage);
    }

    protected function getViewData(): array
    {
        return [
            'laporanData' => $this->getLaporanDataProperty(),
            'tahunList' => TahunApc::orderByDesc('tahunnilai')->get(),
            'ptjList' => KodPtj::all(),
            'jenisLaporan' => $this->jenisLaporan,
            'selectedTahun' => $this->selectedTahun,
            'selectedPtj' => $this->selectedPtj,
            'perPage' => $this->perPage,
        ];
    }

    protected static string $view = 'filament.pages.pusat-laporan';
}
