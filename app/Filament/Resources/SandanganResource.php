<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SandanganResource\Pages;
use App\Models\KodBahagian;
use App\Models\KodJawatan;
use App\Models\KodPtj;
use App\Models\KodUnit;
use App\Models\Pegawai;
use App\Models\Sandangan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SandanganResource extends Resource
{
    protected static ?string $model = Sandangan::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Pengurusan Perkhidmatan';
    protected static ?string $navigationLabel = 'Sandangan & Penempatan';
    protected static ?string $modelLabel = 'Rekod Sandangan';
    protected static ?string $pluralModelLabel = 'Rekod Sandangan & Penempatan';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia() || $user->isPentadbirPtj());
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
        $query = parent::getEloquentQuery()->with(['pegawai.ptj', 'jawatan', 'ptj', 'bahagian', 'unit']);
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
                Forms\Components\Section::make('Maklumat Pegawai & Jawatan')
                    ->description('Perincian kakitangan, skim perkhidmatan dan gred hakiki/memangku.')
                    ->icon('heroicon-m-user')
                    ->schema([
                        Forms\Components\Select::make('nokp')
                            ->label('Pegawai')
                            ->relationship('pegawai', 'nama', function (Builder $query) {
                                $user = auth()->user();
                                if ($user && $user->isPentadbirPtj() && $user->kodptj) {
                                    $query->where('kodptj', $user->kodptj);
                                }
                            })
                            ->getOptionLabelFromRecordUsing(fn (Pegawai $record) => "{$record->nama} ({$record->nokp})")
                            ->required()
                            ->searchable()
                            ->searchDebounce(300)
                            ->columnSpan(['default' => 1, 'sm' => 2]),

                        Forms\Components\Select::make('idjawatan')
                            ->label('Jawatan')
                            ->relationship('jawatan', 'jawatan')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('kodgred')
                            ->label('Kod Skim (Cth: N, UD, W, F)')
                            ->maxLength(10)
                            ->placeholder('N')
                            ->required(),

                        Forms\Components\TextInput::make('gred')
                            ->label('Gred Jawatan (Cth: 19, 22, 41, 54)')
                            ->numeric()
                            ->placeholder('22')
                            ->required(),

                        Forms\Components\Select::make('kategori')
                            ->label('Kumpulan Perkhidmatan')
                            ->options([
                                1 => 'Pengurusan Tertinggi (JUSA / TURUS)',
                                2 => 'Pengurusan & Profesional (P&P)',
                                3 => 'Pelaksana (Gred 19 - 40)',
                                4 => 'Pelaksana (Gred 1 - 18)',
                            ])
                            ->native(false),
                    ])->columns(['default' => 1, 'sm' => 3]),

                Forms\Components\Section::make('Penempatan & Bahagian Bertugas')
                    ->description('Pusat Tanggungjawab (PTJ), bahagian dan unit perkhidmatan.')
                    ->icon('heroicon-m-building-office-2')
                    ->schema([
                        Forms\Components\Select::make('kodptj')
                            ->label('Pusat Tanggungjawab (PTJ)')
                            ->options(KodPtj::pluck('ptj', 'kodptj'))
                            ->searchable()
                            ->live()
                            ->required(),

                        Forms\Components\Select::make('kodbahagian')
                            ->label('Bahagian')
                            ->options(function (Get $get) {
                                $ptj = $get('kodptj');
                                if (!$ptj) return [];
                                return KodBahagian::where('kodptj', $ptj)->pluck('bahagian', 'id');
                            })
                            ->searchable()
                            ->live(),

                        Forms\Components\Select::make('idunit')
                            ->label('Unit')
                            ->options(function (Get $get) {
                                $bahagian = $get('kodbahagian');
                                if (!$bahagian) return [];
                                return KodUnit::where('kodbahagian', $bahagian)->pluck('unit', 'id');
                            })
                            ->searchable(),

                        Forms\Components\DatePicker::make('tkhmskjab')
                            ->label('Tarikh Masuk Jabatan')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\DatePicker::make('tkhmskunit')
                            ->label('Tarikh Masuk Unit')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\DatePicker::make('tkhkeluarjab')
                            ->label('Tarikh Keluar Jabatan')
                            ->native(false)
                            ->displayFormat('d/m/Y'),
                    ])->columns(['default' => 1, 'sm' => 3]),

                Forms\Components\Section::make('Status Perkhidmatan & Pelantikan')
                    ->description('Status memangku, pinjaman dan pengesahan pelantikan.')
                    ->icon('heroicon-m-shield-check')
                    ->schema([
                        Forms\Components\Select::make('st_pangku')
                            ->label('Status Memangku')
                            ->options([
                                'T' => 'Tidak (Hakiki)',
                                'Y' => 'Ya (Memangku)',
                            ])
                            ->default('T')
                            ->native(false)
                            ->required(),

                        Forms\Components\Select::make('st_pinjam')
                            ->label('Status Pinjaman')
                            ->options([
                                'T' => 'Tidak (Biasa)',
                                'Y' => 'Ya (Pinjaman / Pertukaran Sementara)',
                            ])
                            ->default('T')
                            ->native(false)
                            ->required(),

                        Forms\Components\DatePicker::make('tkhlantikannow')
                            ->label('Tarikh Lantikan Semasa')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\DatePicker::make('tkhsahlantikannow')
                            ->label('Tarikh Sah Lantikan')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\Select::make('flag_bersara')
                            ->label('Status Perkhidmatan')
                            ->options([
                                0 => 'Aktif Berkhidmat',
                                1 => 'Telah Bersara / Tamat Perkhidmatan',
                            ])
                            ->default(0)
                            ->native(false),
                    ])->columns(['default' => 1, 'sm' => 3]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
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

                Tables\Columns\TextColumn::make('jawatan.jawatan')
                    ->label('Jawatan')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('gred_lengkap')
                    ->label('Gred')
                    ->badge()
                    ->color('info')
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy('gred', $direction)),

                Tables\Columns\TextColumn::make('ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('status_sandangan')
                    ->label('Status')
                    ->state(function (Sandangan $record): string {
                        if ($record->isMemangku()) return 'Memangku';
                        if ($record->isPinjaman()) return 'Pinjaman';
                        return 'Hakiki';
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Memangku' => 'warning',
                        'Pinjaman' => 'purple',
                        default => 'success',
                    }),

                Tables\Columns\TextColumn::make('tkhmskjab')
                    ->label('Tarikh Masuk Jabatan')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\IconColumn::make('flag_bersara')
                    ->label('Aktif')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->state(fn (Sandangan $record): bool => $record->flag_bersara == 0),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('kodptj')
                    ->label('Pusat Tanggungjawab (PTJ)')
                    ->options(KodPtj::pluck('ptj', 'kodptj'))
                    ->visible(fn () => auth()->user()?->isSuperAdmin() || auth()->user()?->isUrusSetia()),

                Tables\Filters\Filter::make('memangku')
                    ->label('Pegawai Memangku Sahaja')
                    ->query(fn (Builder $query) => $query->where('st_pangku', 'Y')),

                Tables\Filters\Filter::make('pinjaman')
                    ->label('Pegawai Pinjaman Sahaja')
                    ->query(fn (Builder $query) => $query->where('st_pinjam', 'Y')),

                Tables\Filters\Filter::make('aktif')
                    ->label('Kakitangan Aktif (Belum Bersara)')
                    ->query(fn (Builder $query) => $query->where(function ($q) {
                        $q->whereNull('flag_bersara')->orWhere('flag_bersara', 0);
                    })),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->slideOver(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListSandangans::route('/'),
            'create' => Pages\CreateSandangan::route('/create'),
            'edit' => Pages\EditSandangan::route('/{record}/edit'),
        ];
    }
}
