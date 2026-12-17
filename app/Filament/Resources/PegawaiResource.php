<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PegawaiResource\Pages;
use App\Models\KodBahagian;
use App\Models\KodPtj;
use App\Models\KodUnit;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PegawaiResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Pengurusan Perkhidmatan';
    protected static ?string $navigationLabel = 'Profil Pegawai';
    protected static ?string $modelLabel = 'Pegawai';
    protected static ?string $pluralModelLabel = 'Senarai Pegawai';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'nama';

    public static function getGloballySearchableAttributes(): array
    {
        return ['nama', 'nokp'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [
            'No. K/P' => $record->nokp,
            'PTJ' => $record->ptj?->ptj ?? '-',
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check();
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia() || $user->isPentadbirPtj());
    }

    public static function canEdit($record): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        if ($user->isSuperAdmin() || $user->isUrusSetia()) return true;
        if ($user->isPentadbirPtj()) {
            return $record->kodptj === $user->kodptj;
        }
        return false;
    }

    public static function canDelete($record): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia());
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with('ptj');
        $user = auth()->user();

        if ($user && $user->isPentadbirPtj() && $user->kodptj) {
            $query->where('kodptj', $user->kodptj);
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Profil Pegawai')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Maklumat Peribadi')
                            ->icon('heroicon-m-user')
                            ->schema([
                                Forms\Components\TextInput::make('nokp')
                                    ->label('No. Kad Pengenalan')
                                    ->required()
                                    ->maxLength(12)
                                    ->unique(ignoreRecord: true)
                                    ->placeholder('Cth: 850101015555')
                                    ->helperText('12 digit tanpa sengkang (-)'),

                                Forms\Components\TextInput::make('nama')
                                    ->label('Nama Penuh')
                                    ->required()
                                    ->maxLength(100)
                                    ->columnSpan(2)
                                    ->placeholder('Nama mengikut Kad Pengenalan'),

                                Forms\Components\Select::make('jantina')
                                    ->label('Jantina')
                                    ->options([
                                        'L' => 'Lelaki',
                                        'P' => 'Perempuan',
                                    ])
                                    ->required()
                                    ->native(false),

                                Forms\Components\DatePicker::make('tkhlahir')
                                    ->label('Tarikh Lahir')
                                    ->native(false)
                                    ->displayFormat('d/m/Y'),

                                Forms\Components\Select::make('bangsa')
                                    ->label('Bangsa')
                                    ->options([
                                        '01' => 'Melayu',
                                        '02' => 'Cina',
                                        '03' => 'India',
                                        '04' => 'Lain-lain',
                                    ])
                                    ->native(false),

                                Forms\Components\Select::make('agama')
                                    ->label('Agama')
                                    ->options([
                                        '01' => 'Islam',
                                        '02' => 'Buddha',
                                        '03' => 'Hindu',
                                        '04' => 'Kristian',
                                        '05' => 'Lain-lain',
                                    ])
                                    ->native(false),
                            ])->columns(3),

                        Forms\Components\Tabs\Tab::make('Penempatan (PTJ)')
                            ->icon('heroicon-m-building-office-2')
                            ->schema([
                                Forms\Components\Select::make('kodptj')
                                    ->label('Pusat Tanggungjawab (PTJ)')
                                    ->relationship('ptj', 'ptj')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->required()
                                    ->columnSpan(3),

                                Forms\Components\Select::make('kodbahagian')
                                    ->label('Bahagian')
                                    ->options(function (Get $get) {
                                        $ptj = $get('kodptj');
                                        if (!$ptj) return [];
                                        return KodBahagian::where('kodptj', $ptj)->pluck('bahagian', 'id');
                                    })
                                    ->searchable()
                                    ->live()
                                    ->columnSpan(2),

                                Forms\Components\Select::make('idunit')
                                    ->label('Unit')
                                    ->options(function (Get $get) {
                                        $bahagian = $get('kodbahagian');
                                        if (!$bahagian) return [];
                                        return KodUnit::where('kodbahagian', $bahagian)->pluck('unit', 'id');
                                    })
                                    ->searchable()
                                    ->columnSpan(1),

                                Forms\Components\DatePicker::make('tkhmskjab')
                                    ->label('Tarikh Masuk Jabatan')
                                    ->native(false)
                                    ->displayFormat('d/m/Y'),

                                Forms\Components\DatePicker::make('tkhkeluarjab')
                                    ->label('Tarikh Keluar Jabatan')
                                    ->native(false)
                                    ->displayFormat('d/m/Y'),
                            ])->columns(3),

                        Forms\Components\Tabs\Tab::make('Lantikan & Perkhidmatan')
                            ->icon('heroicon-m-briefcase')
                            ->schema([
                                Forms\Components\DatePicker::make('tkhlantikan')
                                    ->label('Tarikh Lantikan Pertama')
                                    ->native(false)
                                    ->displayFormat('d/m/Y'),

                                Forms\Components\DatePicker::make('tkhsahjawatan')
                                    ->label('Tarikh Sah Jawatan')
                                    ->native(false)
                                    ->displayFormat('d/m/Y'),

                                Forms\Components\DatePicker::make('tkhmpencen')
                                    ->label('Tarikh Wajib Bersara')
                                    ->native(false)
                                    ->displayFormat('d/m/Y'),

                                Forms\Components\TextInput::make('umurbersara')
                                    ->label('Opsyen Umur Bersara')
                                    ->numeric()
                                    ->placeholder('55 / 58 / 60'),

                                Forms\Components\Placeholder::make('maklumat_sandangan_terkini')
                                    ->label('Sandangan & Penempatan Terkini (HRMIS)')
                                    ->columnSpanFull()
                                    ->content(function (?Pegawai $record) {
                                        if (!$record) return null;
                                        $sandangan = $record->sandangan()->with(['jawatan', 'ptj', 'bahagian', 'unit'])->latest('id')->first();
                                        if (!$sandangan) {
                                            return new \Illuminate\Support\HtmlString('<span class="text-xs text-slate-400">Tiada rekod sandangan ditemui.</span>');
                                        }

                                        $jawatan = $sandangan->jawatan?->jawatan ?: 'Belum Ditetapkan';
                                        $gred = $sandangan->gred_lengkap ?: '-';
                                        $status = $sandangan->isMemangku() ? '<span class="text-amber-600 font-bold">Memangku</span>' : ($sandangan->isPinjaman() ? '<span class="text-purple-600 font-bold">Pinjaman</span>' : '<span class="text-emerald-600 font-bold">Hakiki</span>');
                                        $penempatan = ($sandangan->ptj?->ptj ?: '-') . ($sandangan->bahagian ? ' &bull; ' . $sandangan->bahagian->bahagian : '');

                                        return new \Illuminate\Support\HtmlString('
                                            <div class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/60 text-xs space-y-1.5">
                                                <div class="flex items-center justify-between">
                                                    <span class="font-bold text-slate-800 dark:text-slate-100">' . e($jawatan) . ' (Gred ' . e($gred) . ')</span>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 dark:bg-slate-700">' . $status . '</span>
                                                </div>
                                                <div class="text-slate-500 dark:text-slate-400">
                                                    Penempatan: ' . e($penempatan) . '
                                                </div>
                                                <div class="text-[11px] text-slate-400">
                                                    Tarikh Masuk Jabatan: ' . ($sandangan->tkhmskjab?->format('d/m/Y') ?: '-') . ' | Tarikh Lantikan Semasa: ' . ($sandangan->tkhlantikannow?->format('d/m/Y') ?: '-') . '
                                                </div>
                                            </div>
                                        ');
                                    }),
                            ])->columns(2),

                        Forms\Components\Tabs\Tab::make('Integriti & Kesihatan')
                            ->icon('heroicon-m-shield-check')
                            ->schema([
                                Forms\Components\Select::make('kodtatatertib')
                                    ->label('Status Tatatertib')
                                    ->options([
                                        '01' => 'Ada Tindakan Tatatertib',
                                        '02' => 'Bebas Tindakan Tatatertib',
                                    ])
                                    ->default('02')
                                    ->native(false),

                                Forms\Components\DatePicker::make('tkhtapisan')
                                    ->label('Tarikh Tapisan Keselamatan')
                                    ->native(false)
                                    ->displayFormat('d/m/Y'),

                                Forms\Components\Placeholder::make('ringkasan_hrmis')
                                    ->label('Rekod Pengisytiharan Harta & Tatatertib (HRMIS)')
                                    ->columnSpanFull()
                                    ->content(function (?Pegawai $record) {
                                        if (!$record) {
                                            return new \Illuminate\Support\HtmlString('<span class="text-xs text-slate-400">Simpan maklumat pegawai dahulu untuk melihat rekod integriti.</span>');
                                        }

                                        $harta = $record->hartaTerkini;
                                        $tatatertibList = $record->tatatertib()->with(['kesalahan', 'hukuman', 'statusAduan'])->get();

                                        $hartaHtml = $harta && $harta->tkhiharta
                                            ? ($harta->isSahLaku()
                                                ? '<span class="inline-flex items-center gap-1 text-emerald-600 font-semibold text-xs">🟢 Sah Laku sehingga ' . $harta->tarikh_luput?->format('d/m/Y') . ' (Diisytihar: ' . \Carbon\Carbon::parse($harta->tkhiharta)->format('d/m/Y') . ')</span>'
                                                : '<span class="inline-flex items-center gap-1 text-rose-600 font-semibold text-xs">🔴 Tamat Tempoh sejak ' . $harta->tarikh_luput?->format('d/m/Y') . ' (Perlu Pengisytiharan Semula)</span>')
                                            : '<span class="text-xs text-slate-500">⚪ Tiada rekod pengisytiharan harta ditemui.</span>';

                                        $tatatertibHtml = '';
                                        if ($tatatertibList->isEmpty()) {
                                            $tatatertibHtml = '<span class="text-emerald-600 font-semibold text-xs">🟢 Bebas daripada sebarang rekod tindakan tatatertib.</span>';
                                        } else {
                                            $tatatertibHtml = '<div class="space-y-1.5 mt-1">';
                                            foreach ($tatatertibList as $aduan) {
                                                $tatatertibHtml .= '<div class="text-xs p-2 rounded-lg bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-900 dark:text-rose-200">';
                                                $tatatertibHtml .= '<strong>Fail: ' . e($aduan->no_fail_aduan ?: 'Tiada No Fail') . '</strong> - ' . e($aduan->kesalahan?->kesalahan ?: 'Kesalahan Tatatertib') . '<br>';
                                                $tatatertibHtml .= '<span class="text-[11px] text-slate-600 dark:text-slate-400">Hukuman: ' . e($aduan->hukuman?->hukuman ?: 'Dalam Tindakan') . ' | Status: ' . e($aduan->statusAduan?->status ?: '-') . '</span>';
                                                $tatatertibHtml .= '</div>';
                                            }
                                            $tatatertibHtml .= '</div>';
                                        }

                                        return new \Illuminate\Support\HtmlString('
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                                                <div>
                                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengisytiharan Harta (5 Tahun)</span>
                                                    <div class="mt-1">' . $hartaHtml . '</div>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Rekod Prosiding Tatatertib</span>
                                                    <div class="mt-1">' . $tatatertibHtml . '</div>
                                                </div>
                                            </div>
                                        ');
                                    }),
                            ])->columns(2),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('ptj'))
            ->columns([
                Tables\Columns\TextColumn::make('nokp')
                    ->label('No. K/P')
                    ->badge()
                    ->color('gray')
                    ->fontFamily('mono')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('No. K/P disalin!'),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('jantina')
                    ->label('Jantina')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'L' => 'Lelaki',
                        'P' => 'Perempuan',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'L' => 'info',
                        'P' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('tkhmskjab')
                    ->label('Msk Jabatan')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tkhmpencen')
                    ->label('Tarikh Bersara')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('nama', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('kodptj')
                    ->label('Tapis Mengikut PTJ')
                    ->relationship('ptj', 'ptj')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('jantina')
                    ->options([
                        'L' => 'Lelaki',
                        'P' => 'Perempuan',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->slideOver(),
                Tables\Actions\EditAction::make()->slideOver(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPegawais::route('/'),
            'create' => Pages\CreatePegawai::route('/create'),
            'edit' => Pages\EditPegawai::route('/{record}/edit'),
        ];
    }
}
