<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TatatertibResource\Pages;
use App\Models\AduanTatatertib;
use App\Models\KodAkta;
use App\Models\KodHukuman;
use App\Models\KodKesalahan;
use App\Models\KodPtj;
use App\Models\KodStatusAduan;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TatatertibResource extends Resource
{
    protected static ?string $model = AduanTatatertib::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-exclamation';
    protected static ?string $navigationGroup = 'Pengurusan Perkhidmatan';
    protected static ?string $navigationLabel = 'Integriti & Tatatertib';
    protected static ?string $modelLabel = 'Rekod Tatatertib';
    protected static ?string $pluralModelLabel = 'Rekod Integriti & Tatatertib';
    protected static ?int $navigationSort = 5;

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
            return $record->kod_ptj === $user->kodptj;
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
        $query = parent::getEloquentQuery()->with(['pegawai.ptj', 'kesalahan', 'statusAduan', 'hukuman', 'akta', 'ptj']);
        $user = auth()->user();

        if ($user && $user->isPentadbirPtj() && $user->kodptj) {
            $query->where('kod_ptj', $user->kodptj);
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Maklumat Pegawai & Rujukan Kes')
                    ->description('Perincian pegawai dan no. fail siasatan tatatertib.')
                    ->icon('heroicon-m-user')
                    ->schema([
                        Forms\Components\Select::make('ic_aduan')
                            ->label('Pegawai Yang Dituduh / Disiasat')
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
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($pegawai = Pegawai::where('nokp', $state)->first()) {
                                    $set('nama_aduan', $pegawai->nama);
                                    $set('kod_ptj', $pegawai->kodptj);
                                }
                            })
                            ->columnSpan(['default' => 1, 'sm' => 2]),

                        Forms\Components\Hidden::make('nama_aduan'),

                        Forms\Components\Select::make('kod_ptj')
                            ->label('Pusat Tanggungjawab (PTJ)')
                            ->options(KodPtj::pluck('ptj', 'kodptj'))
                            ->searchable()
                            ->required(),

                        Forms\Components\TextInput::make('no_fail_aduan')
                            ->label('No. Fail Tatatertib')
                            ->required()
                            ->placeholder('Cth: JKNK/TT/2021/04')
                            ->maxLength(255),

                        Forms\Components\DatePicker::make('tkh_salah')
                            ->label('Tarikh Kesalahan')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\DatePicker::make('tkh_tindak_ptj')
                            ->label('Tarikh Tindakan PTJ')
                            ->native(false)
                            ->displayFormat('d/m/Y'),
                    ])->columns(['default' => 1, 'sm' => 3]),

                Forms\Components\Section::make('Status Prosiding & Hukuman')
                    ->description('Penetapan status prosiding tatatertib dan keputusan lembaga.')
                    ->icon('heroicon-m-scale')
                    ->schema([
                        Forms\Components\Select::make('kod_kesalahan')
                            ->label('Jenis Kesalahan')
                            ->options(KodKesalahan::pluck('kesalahan', 'kod_kesalahan'))
                            ->searchable()
                            ->required(),

                        Forms\Components\Select::make('kod_akta')
                            ->label('Peruntukan Akta / Peraturan')
                            ->options(KodAkta::pluck('akta', 'kod_akta'))
                            ->searchable(),

                        Forms\Components\Select::make('kod_status')
                            ->label('Status Prosiding Tatatertib')
                            ->options(KodStatusAduan::pluck('status', 'kod_status'))
                            ->searchable()
                            ->required(),

                        Forms\Components\Select::make('kod_hukuman')
                            ->label('Hukuman Dijatuhkan (Jika Ada)')
                            ->options(KodHukuman::pluck('hukuman', 'kod_hukuman'))
                            ->searchable(),

                        Forms\Components\DatePicker::make('tkh_hukuman')
                            ->label('Tarikh Hukuman')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\Textarea::make('lain2status')
                            ->label('Catatan Lembaga Tatatertib')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(['default' => 1, 'sm' => 2]),

                Forms\Components\Section::make('Maklumat Pengadu (Jika Berkenaan)')
                    ->icon('heroicon-m-identification')
                    ->collapsed()
                    ->schema([
                        Forms\Components\TextInput::make('nama_pengadu')
                            ->label('Nama Pengadu')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('ic_pengadu')
                            ->label('No. K/P Pengadu')
                            ->maxLength(12),

                        Forms\Components\Textarea::make('alamat')
                            ->label('Alamat / Bahagian Pengadu')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama')
                    ->label('Pegawai Terlibat')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('ic_aduan')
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

                Tables\Columns\TextColumn::make('no_fail_aduan')
                    ->label('No. Fail')
                    ->fontFamily('mono')
                    ->searchable(),

                Tables\Columns\TextColumn::make('kesalahan.kesalahan')
                    ->label('Jenis Kesalahan')
                    ->wrap()
                    ->limit(35),

                Tables\Columns\TextColumn::make('statusAduan.status')
                    ->label('Status Prosiding')
                    ->badge()
                    ->color(fn ($state) => str_contains(strtolower((string)$state), 'hukuman') ? 'danger' : 'warning')
                    ->wrap(),

                Tables\Columns\TextColumn::make('hukuman.hukuman')
                    ->label('Keputusan Hukuman')
                    ->badge()
                    ->color('danger')
                    ->placeholder('Tiada Hukuman / Belum Selesai')
                    ->wrap(),

                Tables\Columns\TextColumn::make('status_apc')
                    ->label('Impak Saringan APC')
                    ->state(fn (AduanTatatertib $record) => 'Halangan APC')
                    ->badge()
                    ->color('danger')
                    ->icon('heroicon-m-no-symbol'),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('kod_status')
                    ->label('Status Prosiding')
                    ->options(KodStatusAduan::pluck('status', 'kod_status')),

                Tables\Filters\SelectFilter::make('kod_hukuman')
                    ->label('Jenis Hukuman')
                    ->options(KodHukuman::pluck('hukuman', 'kod_hukuman')),

                Tables\Filters\SelectFilter::make('kod_ptj')
                    ->label('Pusat Tanggungjawab (PTJ)')
                    ->options(KodPtj::pluck('ptj', 'kodptj'))
                    ->visible(fn () => auth()->user()?->isSuperAdmin() || auth()->user()?->isUrusSetia()),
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
            'index' => Pages\ListTatatertibs::route('/'),
            'create' => Pages\CreateTatatertib::route('/create'),
            'edit' => Pages\EditTatatertib::route('/{record}/edit'),
        ];
    }
}
