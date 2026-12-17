<?php

namespace App\Filament\Widgets;

use App\Models\KodPtj;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class KuotaApcWidget extends BaseWidget
{
    protected static ?string $heading = 'Pemantauan Kuota 8% APC Mengikut Agensi (Pekeliling Perkhidmatan Bil. 13/2012)';
    protected static ?int $sort = 6;
    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia() || $user->isPentadbirPtj());
    }

    public function table(Table $table): Table
    {
        $user = auth()->user();
        $isPtj = $user && $user->isPentadbirPtj() && $user->kodptj;

        $query = KodPtj::query()
            ->withCount([
                'pegawai as total_pegawai' => function ($q) {
                    $q->where(function ($sub) {
                        $sub->whereNull('flag_bersara')->orWhere('flag_bersara', 0);
                    });
                },
            ]);

        if ($isPtj) {
            $query->where('kodptj', $user->kodptj);
        }

        return $table
            ->query($query)
            ->columns([
                Tables\Columns\TextColumn::make('ptj')
                    ->label('Pusat Tanggungjawab (PTJ)')
                    ->weight('bold')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('kodptj')
                    ->label('Kod PTJ')
                    ->badge()
                    ->color('gray')
                    ->fontFamily('mono'),

                Tables\Columns\TextColumn::make('total_pegawai')
                    ->label('Staf Aktif')
                    ->alignCenter()
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn ($state) => number_format((int)$state) . ' orang'),

                Tables\Columns\TextColumn::make('kuota_8')
                    ->label('Had Kuota APC (8%)')
                    ->alignCenter()
                    ->state(fn (KodPtj $record) => (int) floor(($record->total_pegawai ?? 0) * 0.08))
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn ($state) => "{$state} penerima"),

                Tables\Columns\TextColumn::make('calon_apc')
                    ->label('Calon Diperakukan')
                    ->alignCenter()
                    ->state(function (KodPtj $record) {
                        return DB::table('tmarkah')
                            ->join('tpegawai', 'tmarkah.nokp', '=', 'tpegawai.nokp')
                            ->where('tpegawai.kodptj', $record->kodptj)
                            ->where('tmarkah.calonapc', 'Y')
                            ->count();
                    })
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn ($state) => "{$state} calon"),

                Tables\Columns\TextColumn::make('status_kuota')
                    ->label('Status Pemenuhan Kuota')
                    ->state(function (KodPtj $record) {
                        $kuota = (int) floor(($record->total_pegawai ?? 0) * 0.08);
                        $calon = DB::table('tmarkah')
                            ->join('tpegawai', 'tmarkah.nokp', '=', 'tpegawai.nokp')
                            ->where('tpegawai.kodptj', $record->kodptj)
                            ->where('tmarkah.calonapc', 'Y')
                            ->count();

                        if ($kuota <= 0) return 'Tiada Perjawatan';
                        if ($calon > $kuota) return 'Melebihi Kuota (' . ($calon - $kuota) . ')';
                        if ($calon === $kuota) return 'Kuota Penuh';
                        return 'Baki: ' . ($kuota - $calon) . ' tempat';
                    })
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        str_contains($state, 'Melebihi') => 'danger',
                        $state === 'Kuota Penuh' => 'success',
                        str_contains($state, 'Baki') => 'info',
                        default => 'gray',
                    }),
            ])
            ->paginated(false);
    }
}
