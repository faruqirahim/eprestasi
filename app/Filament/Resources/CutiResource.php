<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CutiResource\Pages;
use App\Models\Cuti;
use App\Models\KodCuti;
use App\Models\Pegawai;
use App\Models\TahunApc;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CutiResource extends Resource
{
    protected static ?string $model = Cuti::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Pengurusan Perkhidmatan';
    protected static ?string $navigationLabel = 'Rekod Cuti Pegawai';
    protected static ?string $modelLabel = 'Rekod Cuti';
    protected static ?string $pluralModelLabel = 'Rekod Cuti Pegawai';
    protected static ?int $navigationSort = 3;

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
            return $record->pegawai?->kodptj === $user->kodptj;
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
        $query = parent::getEloquentQuery()->with(['pegawai.ptj', 'jenisCuti', 'tahun']);
        $user = auth()->user();

        if ($user && $user->isPentadbirPtj() && $user->kodptj) {
            $query->whereHas('pegawai', function (Builder $q) use ($user) {
                $q->where('kodptj', $user->kodptj);
            });
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Maklumat Cuti Pegawai')
                    ->description('Daftar atau kemaskini rekod cuti kakitangan.')
                    ->icon('heroicon-m-calendar-days')
                    ->schema([
                        Forms\Components\Select::make('tahunnilai')
                            ->label('Tahun Penilaian')
                            ->options(function () {
                                return TahunApc::orderByDesc('tahunnilai')
                                    ->get()
                                    ->mapWithKeys(fn ($item) => [$item->id => "Tahun {$item->tahunnilai} (APC {$item->tahunapc})"]);
                            })
                            ->required()
                            ->searchable()
                            ->preload(),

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
                            ->columnSpan(2),

                        Forms\Components\Select::make('kodcuti')
                            ->label('Jenis Cuti')
                            ->options(KodCuti::pluck('cuti', 'kodcuti'))
                            ->required()
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('bilcuti')
                            ->label('Bilangan Hari Cuti')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->suffix('Hari')
                            ->helperText('Jumlah hari cuti yang diambil pada tahun dinilai'),

                        Forms\Components\Textarea::make('catatan')
                            ->label('Catatan / Keterangan Cuti')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(3),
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

                Tables\Columns\TextColumn::make('pegawai.ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('jenisCuti.cuti')
                    ->label('Jenis Cuti')
                    ->badge()
                    ->color('warning')
                    ->searchable(),

                Tables\Columns\TextColumn::make('bilcuti')
                    ->label('Tempoh')
                    ->badge()
                    ->color(fn ($state) => $state >= 180 ? 'danger' : 'info')
                    ->formatStateUsing(fn ($state) => "{$state} Hari")
                    ->sortable(),

                Tables\Columns\TextColumn::make('tahun.tahunnilai')
                    ->label('Tahun')
                    ->sortable(),

                Tables\Columns\TextColumn::make('catatan')
                    ->label('Catatan')
                    ->limit(35)
                    ->toggleable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('kodcuti')
                    ->label('Jenis Cuti')
                    ->options(KodCuti::pluck('cuti', 'kodcuti')),

                Tables\Filters\SelectFilter::make('tahunnilai')
                    ->label('Tahun Penilaian')
                    ->options(fn () => TahunApc::orderByDesc('tahunnilai')->pluck('tahunnilai', 'id')),

                Tables\Filters\Filter::make('cuti_panjang')
                    ->label('Cuti Melebihi 180 Hari')
                    ->query(fn (Builder $query) => $query->where('bilcuti', '>=', 180)),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListCutis::route('/'),
            'create' => Pages\CreateCuti::route('/create'),
            'edit' => Pages\EditCuti::route('/{record}/edit'),
        ];
    }
}
