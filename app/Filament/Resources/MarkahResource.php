<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MarkahResource\Pages;
use App\Models\Markah;
use App\Models\Pegawai;
use App\Models\TahunApc;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MarkahResource extends Resource
{
    protected static ?string $model = Markah::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Penilaian Prestasi (LNPT)';
    protected static ?string $navigationLabel = 'Markah LNPT & Calon APC';
    protected static ?string $modelLabel = 'Rekod Prestasi';
    protected static ?string $pluralModelLabel = 'Markah LNPT & Senarai APC';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'nokp';

    public static function getGloballySearchableAttributes(): array
    {
        return ['nokp', 'pegawai.nama'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'Pegawai' => $record->pegawai?->nama ?? 'Tidak Diketahui',
            'Markah Purata' => ($record->purata ? $record->purata . '%' : '-'),
            'Status APC' => ($record->calonapc === 'Y' ? 'Layak Calon APC' : 'Bukan Calon'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check();
    }

    public static function canCreate(): bool
    {
        return auth()->check();
    }

    public static function canEdit($record): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        if ($user->isSuperAdmin() || $user->isUrusSetia()) return true;
        if ($user->isPentadbirPtj()) {
            return $record->pegawai?->kodptj === $user->kodptj;
        }
        return true; // Pegawai Penilai can score
    }

    public static function canDelete($record): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia());
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['pegawai.ptj', 'tahun']);
        $user = auth()->user();

        if ($user && $user->isPentadbirPtj() && $user->kodptj) {
            $query->whereHas('pegawai', fn ($q) => $q->where('kodptj', $user->kodptj));
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make([
                    'default' => 1,
                    'lg' => 3,
                ])->schema([
                    // Bahagian Borang Utama (Span 2 pada Desktop)
                    Forms\Components\Group::make([
                        Forms\Components\Section::make('Maklumat Pegawai & Sesi Penilaian')
                            ->description('Pilih pegawai dan sesi tahun penilaian LNPT.')
                            ->icon('heroicon-m-user-circle')
                            ->schema([
                                Forms\Components\Select::make('tahunnilai')
                                    ->label('Tahun Penilaian LNPT')
                                    ->options(function () {
                                        return TahunApc::orderByDesc('tahunnilai')
                                            ->get()
                                            ->mapWithKeys(function ($item) {
                                                return [$item->id => "Tahun {$item->tahunnilai} (Saringan APC {$item->tahunapc})"];
                                            });
                                    })
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->columnSpan(['default' => 1, 'sm' => 1]),

                                Forms\Components\Select::make('nokp')
                                    ->label('Pegawai Yang Dinilai')
                                    ->relationship('pegawai', 'nama')
                                    ->getOptionLabelFromRecordUsing(fn (Pegawai $record) => "{$record->nama} (No. K/P: {$record->nokp})")
                                    ->required()
                                    ->searchable()
                                    ->searchDebounce(300)
                                    ->columnSpan(['default' => 1, 'sm' => 2]),
                            ])
                            ->columns(['default' => 1, 'sm' => 3]),

                        Forms\Components\Section::make('Kemasukan Markah Penilaian')
                            ->description('Masukkan markah penilaian tahunan daripada Pegawai Penilai Pertama & Kedua.')
                            ->icon('heroicon-m-calculator')
                            ->schema([
                                Forms\Components\TextInput::make('markahp1')
                                    ->label('Markah PPP (Penilai 1)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('%')
                                    ->prefixIcon('heroicon-m-user')
                                    ->placeholder('0.00')
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        static::calculatePurata($get, $set);
                                    }),

                                Forms\Components\TextInput::make('markahp2')
                                    ->label('Markah PPK (Penilai 2)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->step(0.01)
                                    ->suffix('%')
                                    ->prefixIcon('heroicon-m-user-group')
                                    ->placeholder('0.00')
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        static::calculatePurata($get, $set);
                                    }),

                                Forms\Components\TextInput::make('purata')
                                    ->label('Markah Purata Akhir')
                                    ->numeric()
                                    ->suffix('%')
                                    ->prefixIcon('heroicon-m-chart-bar')
                                    ->required()
                                    ->readOnly()
                                    ->helperText('Dikira secara automatik'),
                            ])
                            ->columns(['default' => 1, 'sm' => 3]),

                        Forms\Components\Section::make('Persidangan & Catatan Panel PPSM')
                            ->icon('heroicon-m-chat-bubble-bottom-center-text')
                            ->schema([
                                Forms\Components\Select::make('persidangan')
                                    ->label('Siri Persidangan PPSM')
                                    ->options([
                                        1 => 'Persidangan Siri 1',
                                        2 => 'Persidangan Siri 2',
                                        3 => 'Persidangan Siri 3',
                                        4 => 'Persidangan Siri 4',
                                    ])
                                    ->native(false),

                                Forms\Components\Select::make('calonapc')
                                    ->label('Status Kelayakan APC')
                                    ->options([
                                        'Y' => 'Layak Calon APC',
                                        'T' => 'Tidak Layak',
                                    ])
                                    ->native(false)
                                    ->live(),

                                Forms\Components\Textarea::make('catatan')
                                    ->label('Catatan / Justifikasi Panel PPSM')
                                    ->placeholder('Masukkan ulasan, pertimbangan khas atau justifikasi panel jika ada...')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])
                            ->columns(['default' => 1, 'sm' => 2]),
                    ])->columnSpan(['default' => 1, 'lg' => 2]),

                    // Bahagian Sisi: Status Prestasi Semasa & Panduan Pekeliling (Span 1 pada Desktop)
                    Forms\Components\Group::make([
                        Forms\Components\Section::make('Status Prestasi Semasa')
                            ->icon('heroicon-m-chart-pie')
                            ->schema([
                                Forms\Components\Placeholder::make('live_score_display')
                                    ->label('')
                                    ->content(function (Get $get, ?Markah $record) {
                                        $purata = floatval($get('purata') ?? $record?->purata ?? 0);
                                        $calonApc = $get('calonapc') ?? $record?->calonapc ?? 'T';
                                        $nokp = $get('nokp') ?? $record?->nokp;
                                        $pegawai = $nokp ? Pegawai::with(['hartaTerkini', 'tatatertib.kesalahan', 'tatatertib.hukuman', 'tatatertib.statusAduan'])->where('nokp', $nokp)->first() : null;

                                        return view('filament.forms.components.markah-live-score', [
                                            'purata' => $purata,
                                            'calonApc' => $calonApc,
                                            'pegawai' => $pegawai,
                                        ]);
                                    }),
                            ]),

                        Forms\Components\Section::make('Garis Panduan Saringan APC')
                            ->icon('heroicon-m-shield-check')
                            ->schema([
                                Forms\Components\Placeholder::make('panduan_pekeliling')
                                    ->label('')
                                    ->content(new \Illuminate\Support\HtmlString('
                                        <div class="space-y-2.5 text-xs text-slate-600 dark:text-slate-400">
                                            <div class="flex items-start gap-2">
                                                <span class="inline-flex items-center justify-center h-4 w-4 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold dark:bg-emerald-950 dark:text-emerald-400">✓</span>
                                                <span>Markah purata LNPT <strong>85% dan ke atas</strong> bagi tahun dinilai.</span>
                                            </div>
                                            <div class="flex items-start gap-2">
                                                <span class="inline-flex items-center justify-center h-4 w-4 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold dark:bg-emerald-950 dark:text-emerald-400">✓</span>
                                                <span>Bebas daripada sebarang <strong>tindakan tatatertib</strong>.</span>
                                            </div>
                                            <div class="flex items-start gap-2">
                                                <span class="inline-flex items-center justify-center h-4 w-4 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold dark:bg-emerald-950 dark:text-emerald-400">✓</span>
                                                <span>Lulus <strong>tapisan keutuhan SPRM</strong>.</span>
                                            </div>
                                            <div class="flex items-start gap-2">
                                                <span class="inline-flex items-center justify-center h-4 w-4 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold dark:bg-emerald-950 dark:text-emerald-400">✓</span>
                                                <span>Telah <strong>mengisytiharkan harta</strong> dalam tempoh sah laku 5 tahun.</span>
                                            </div>
                                            <div class="flex items-start gap-2">
                                                <span class="inline-flex items-center justify-center h-4 w-4 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold dark:bg-emerald-950 dark:text-emerald-400">✓</span>
                                                <span>Diperakukan oleh Jawatankuasa Panel PPSM Agensi.</span>
                                            </div>
                                        </div>
                                    ')),
                            ]),
                    ])->columnSpan(['default' => 1, 'lg' => 1]),
                ]),
            ]);
    }

    protected static function calculatePurata(Get $get, Set $set): void
    {
        $p1 = floatval($get('markahp1') ?? 0);
        $p2 = floatval($get('markahp2') ?? 0);
        $purata = 0;

        if ($p1 > 0 && $p2 > 0) {
            $purata = round(($p1 + $p2) / 2, 2);
        } elseif ($p1 > 0) {
            $purata = round($p1, 2);
        } elseif ($p2 > 0) {
            $purata = round($p2, 2);
        }

        $purata = min(100, max(0, $purata));
        $set('purata', number_format($purata, 2, '.', ''));

        if ($purata >= 85) {
            $set('calonapc', 'Y');
        } else {
            $set('calonapc', 'T');
        }
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['pegawai.ptj', 'tahun']))
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama')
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

                Tables\Columns\TextColumn::make('pegawai.ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('tahun.tahunapc')
                    ->label('Tahun APC')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('purata')
                    ->label('Purata Markah')
                    ->sortable()
                    ->badge()
                    ->color(fn (float $state): string => match (true) {
                        $state >= 85.00 => 'success',
                        $state >= 65.00 => 'warning',
                        default => 'danger',
                    })
                    ->formatStateUsing(fn ($state) => number_format((float)$state, 2) . '%'),

                Tables\Columns\TextColumn::make('calonapc')
                    ->label('Calon APC')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'Y' => 'LAYAK APC',
                        'T' => 'TIDAK LAYAK',
                        default => 'BELUM DISEMAK',
                    })
                    ->color(fn ($state): string => match ($state) {
                        'Y' => 'success',
                        'T' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('persidangan')
                    ->label('Sidang')
                    ->formatStateUsing(fn ($state) => $state ? "Sidang {$state}" : '-')
                    ->toggleable(),
            ])
            ->defaultSort('purata', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('tahunnilai')
                    ->label('Tahun Penilaian')
                    ->options(fn () => TahunApc::orderByDesc('tahunnilai')
                        ->get()
                        ->mapWithKeys(fn ($item) => [$item->id => "Tahun {$item->tahunnilai} (APC {$item->tahunapc})"])
                    ),

                Tables\Filters\SelectFilter::make('calonapc')
                    ->label('Status Calon APC')
                    ->options([
                        'Y' => 'Layak Calon APC',
                        'T' => 'Tidak Layak',
                    ]),

                Tables\Filters\Filter::make('prestasi_cemerlang')
                    ->label('Markah Cemerlang (>= 85%)')
                    ->query(fn (Builder $query): Builder => $query->where('purata', '>=', 85)),

                Tables\Filters\Filter::make('prestasi_rendah')
                    ->label('Markah Rendah (< 65%)')
                    ->query(fn (Builder $query): Builder => $query->where('purata', '<', 65)->where('purata', '>', 0)),
            ])
            ->actions([
                Tables\Actions\Action::make('pratontonDokumen')
                    ->label('Pratonton & Cetak')
                    ->icon('heroicon-m-eye')
                    ->color('primary')
                    ->slideOver()
                    ->modalHeading(fn (Markah $record) => "Pratonton Dokumen Rasmi - " . ($record->pegawai?->nama ?? $record->nokp))
                    ->modalDescription('Semak paparan dokumen surat rasmi/sijil dan cetak terus tanpa meninggalkan sistem.')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(function (Markah $record) {
                        return view('filament.components.modal-dokumen-preview', [
                            'markah' => $record,
                        ]);
                    }),

                Tables\Actions\Action::make('sahCalon')
                    ->label('Sahkan APC')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Markah $record) => $record->calonapc !== 'Y')
                    ->action(function (Markah $record) {
                        $record->update(['calonapc' => 'Y']);
                        Notification::make()
                            ->title('Calon Disahkan')
                            ->body("Pegawai {$record->pegawai?->nama} telah disahkan sebagai calon layak APC.")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('cetakSuratLnpt')
                        ->label('Surat Keputusan LNPT')
                        ->icon('heroicon-m-document-text')
                        ->color('info')
                        ->url(fn (Markah $record) => route('cetak.surat-lnpt', $record))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('cetakSuratApc')
                        ->label('Surat Penganugerahan APC')
                        ->icon('heroicon-m-trophy')
                        ->color('success')
                        ->visible(fn (Markah $record) => $record->calonapc === 'Y')
                        ->url(fn (Markah $record) => route('cetak.surat-apc', $record))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('cetakSijilApc')
                        ->label('Sijil Cemerlang APC')
                        ->icon('heroicon-m-sparkles')
                        ->color('warning')
                        ->visible(fn (Markah $record) => $record->calonapc === 'Y')
                        ->url(fn (Markah $record) => route('cetak.sijil-apc', $record))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('cetakSuratPgt')
                        ->label('Perakuan Pergerakan Gaji (PGT)')
                        ->icon('heroicon-m-banknotes')
                        ->color('primary')
                        ->url(fn (Markah $record) => route('cetak.surat-pgt', $record))
                        ->openUrlInNewTab(),
                ])
                ->label('Cetak Dokumen')
                ->icon('heroicon-m-printer')
                ->color('gray')
                ->button(),

                Tables\Actions\EditAction::make()->slideOver(),
                Tables\Actions\ViewAction::make()->slideOver(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('sahkanSemuaApc')
                        ->label('Sahkan Calon APC Pukal')
                        ->icon('heroicon-m-check-badge')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['calonapc' => 'Y'])),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMarkahs::route('/'),
            'create' => Pages\CreateMarkah::route('/create'),
            'edit' => Pages\EditMarkah::route('/{record}/edit'),
        ];
    }
}
