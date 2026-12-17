<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BelumSetMarkahResource\Pages;
use App\Models\KodPtj;
use App\Models\Markah;
use App\Models\Pegawai;
use App\Models\TahunApc;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BelumSetMarkahResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static ?string $navigationGroup = 'Penilaian Prestasi (LNPT)';
    protected static ?string $navigationLabel = 'Pegawai Belum Set Markah';
    protected static ?string $modelLabel = 'Pegawai Belum Dinilai';
    protected static ?string $pluralModelLabel = 'Senarai Pegawai Belum Set Markah';
    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia() || $user->isPentadbirPtj());
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with('ptj')
            ->where(function ($q) {
                $q->whereNull('flag_bersara')->orWhere('flag_bersara', '0');
            });

        $user = auth()->user();
        if ($user && $user->isPentadbirPtj() && $user->kodptj) {
            $query->where('kodptj', $user->kodptj);
        }

        return $query;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('nokp')
                    ->label('No. K/P')
                    ->badge()
                    ->color('gray')
                    ->fontFamily('mono')
                    ->searchable(),

                Tables\Columns\TextColumn::make('ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('jantina')
                    ->label('Jantina')
                    ->formatStateUsing(fn ($state) => $state === 'L' ? 'Lelaki' : ($state === 'P' ? 'Perempuan' : '-'))
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('status_penilaian')
                    ->label('Status LNPT')
                    ->default('Belum Dinilai')
                    ->badge()
                    ->color('danger'),
            ])
            ->defaultSort('nama', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('tahunnilai')
                    ->label('Tahun Penilaian')
                    ->options(function () {
                        return TahunApc::orderByDesc('tahunnilai')
                            ->get()
                            ->mapWithKeys(fn ($item) => [$item->id => "Tahun {$item->tahunnilai} (APC {$item->tahunapc})"]);
                    })
                    ->default(fn () => TahunApc::max('id'))
                    ->query(function (Builder $query, array $data): Builder {
                        $yearId = $data['value'] ?? null;
                        if (!$yearId) {
                            return $query;
                        }

                        return $query->whereDoesntHave('markah', function (Builder $q) use ($yearId) {
                            $q->where('tahunnilai', $yearId)->where('purata', '>', 0);
                        });
                    }),

                Tables\Filters\SelectFilter::make('kodptj')
                    ->label('Pusat Tanggungjawab (PTJ)')
                    ->options(KodPtj::pluck('ptj', 'kodptj'))
                    ->searchable()
                    ->visible(fn () => auth()->user()?->isSuperAdmin() || auth()->user()?->isUrusSetia()),
            ])
            ->actions([
                Tables\Actions\Action::make('isiMarkah')
                    ->label('Isi Markah Sekarang')
                    ->icon('heroicon-m-pencil-square')
                    ->color('primary')
                    ->form([
                        Forms\Components\Select::make('tahunnilai')
                            ->label('Tahun Penilaian')
                            ->options(function () {
                                return TahunApc::orderByDesc('tahunnilai')
                                    ->get()
                                    ->mapWithKeys(fn ($item) => [$item->id => "Tahun {$item->tahunnilai} (APC {$item->tahunapc})"]);
                            })
                            ->default(fn () => TahunApc::max('id'))
                            ->required(),

                        Forms\Components\TextInput::make('markahp1')
                            ->label('Markah PPP (Penilai 1)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->required(),

                        Forms\Components\TextInput::make('markahp2')
                            ->label('Markah PPK (Penilai 2)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->required(),
                    ])
                    ->action(function (Pegawai $record, array $data) {
                        $p1 = floatval($data['markahp1'] ?? 0);
                        $p2 = floatval($data['markahp2'] ?? 0);
                        $purata = round(($p1 + $p2) / 2, 2);
                        $calonApc = $purata >= 85 ? 'Y' : 'T';

                        $markah = Markah::create([
                            'nokp' => $record->nokp,
                            'tahunnilai' => $data['tahunnilai'],
                            'markahp1' => $p1,
                            'markahp2' => $p2,
                            'purata' => $purata,
                            'calonapc' => $calonApc,
                            'persidangan' => 1,
                        ]);

                        Notification::make()
                            ->title('Markah Berjaya Disimpan')
                            ->body("Markah purata {$purata}% telah disimpan bagi {$record->nama}.")
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBelumSetMarkahs::route('/'),
        ];
    }
}
