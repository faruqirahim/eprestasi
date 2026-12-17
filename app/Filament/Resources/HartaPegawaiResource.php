<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HartaPegawaiResource\Pages;
use App\Models\HartaPegawai;
use App\Models\KodPtj;
use App\Models\Pegawai;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HartaPegawaiResource extends Resource
{
    protected static ?string $model = HartaPegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';
    protected static ?string $navigationGroup = 'Pengurusan Perkhidmatan';
    protected static ?string $navigationLabel = 'Pengisytiharan Harta';
    protected static ?string $modelLabel = 'Pengisytiharan Harta';
    protected static ?string $pluralModelLabel = 'Rekod Pengisytiharan Harta';
    protected static ?int $navigationSort = 4;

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
        $query = parent::getEloquentQuery()->with('pegawai.ptj');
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
                Forms\Components\Section::make('Maklumat Pengisytiharan Harta')
                    ->description('Perekodan tarikh pengisytiharan harta kakitangan (Pekeliling Perkhidmatan Bil. 3/2002).')
                    ->icon('heroicon-m-document-check')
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

                        Forms\Components\DatePicker::make('tkhiharta')
                            ->label('Tarikh Pengisytiharan Harta')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->required()
                            ->default(now())
                            ->helperText('Tempoh sah laku adalah 5 tahun dari tarikh ini'),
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

                Tables\Columns\TextColumn::make('pegawai.ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('tkhiharta')
                    ->label('Tarikh Isytihar')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tarikh_luput')
                    ->label('Tarikh Luput (5 Tahun)')
                    ->state(fn (HartaPegawai $record) => $record->tarikh_luput?->format('d/m/Y') ?: '-')
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy('tkhiharta', $direction)),

                Tables\Columns\TextColumn::make('status_sahlaku')
                    ->label('Status Kelayakan APC')
                    ->state(function (HartaPegawai $record): string {
                        return $record->isSahLaku() ? 'Sah Laku' : 'Tamat Tempoh';
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Sah Laku' => 'success',
                        'Tamat Tempoh' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'Sah Laku' => 'heroicon-m-check-circle',
                        'Tamat Tempoh' => 'heroicon-m-x-circle',
                        default => 'heroicon-m-minus',
                    }),
            ])
            ->defaultSort('tkhiharta', 'desc')
            ->filters([
                Tables\Filters\Filter::make('sah_laku')
                    ->label('Pengisytiharan Masih Sah Laku (< 5 Tahun)')
                    ->query(fn (Builder $query) => $query->where('tkhiharta', '>=', now()->subYears(5))),

                Tables\Filters\Filter::make('tamat_tempoh')
                    ->label('Tamat Tempoh (≥ 5 Tahun)')
                    ->query(fn (Builder $query) => $query->where('tkhiharta', '<', now()->subYears(5))),

                Tables\Filters\SelectFilter::make('kodptj')
                    ->label('Pusat Tanggungjawab (PTJ)')
                    ->options(KodPtj::pluck('ptj', 'kodptj'))
                    ->query(function (Builder $query, array $data) {
                        if ($val = $data['value'] ?? null) {
                            $query->whereHas('pegawai', fn ($q) => $q->where('kodptj', $val));
                        }
                    })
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
            'index' => Pages\ListHartaPegawais::route('/'),
            'create' => Pages\CreateHartaPegawai::route('/create'),
            'edit' => Pages\EditHartaPegawai::route('/{record}/edit'),
        ];
    }
}
