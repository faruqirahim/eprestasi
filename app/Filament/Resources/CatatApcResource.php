<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CatatApcResource\Pages;
use App\Models\CatatApc;
use App\Models\KodPtj;
use App\Models\Markah;
use App\Models\TahunApc;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CatatApcResource extends Resource
{
    protected static ?string $model = CatatApc::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationGroup = 'Persidangan PPSM & APC';
    protected static ?string $navigationLabel = 'Asas Pertimbangan APC';
    protected static ?string $modelLabel = 'Catatan Asas Pertimbangan';
    protected static ?string $pluralModelLabel = 'Catatan Asas Pertimbangan APC';
    protected static ?int $navigationSort = 4;

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia() || $user->isPentadbirPtj());
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia());
    }

    public static function canEdit($record): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        if ($user->isSuperAdmin() || $user->isUrusSetia()) return true;
        if ($user->isPentadbirPtj()) {
            return $record->markah?->pegawai?->kodptj === $user->kodptj;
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
        $query = parent::getEloquentQuery()->with(['markah.pegawai.ptj', 'markah.tahun']);
        $user = auth()->user();

        if ($user && $user->isPentadbirPtj() && $user->kodptj) {
            $query->whereHas('markah.pegawai', function (Builder $q) use ($user) {
                $q->where('kodptj', $user->kodptj);
            });
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Maklumat Calon & Penilaian APC')
                    ->description('Pilihan rekod markah dan pegawai calon penerima APC.')
                    ->icon('heroicon-m-user-circle')
                    ->schema([
                        Forms\Components\Select::make('tmarkah_id')
                            ->label('Rekod Penilaian Markah / Calon')
                            ->relationship('markah', 'id', function (Builder $query) {
                                $user = auth()->user();
                                if ($user && $user->isPentadbirPtj() && $user->kodptj) {
                                    $query->whereHas('pegawai', fn ($q) => $q->where('kodptj', $user->kodptj));
                                }
                            })
                            ->getOptionLabelFromRecordUsing(function (Markah $record) {
                                $nama = $record->pegawai?->nama ?: 'Pegawai';
                                $purata = $record->purata ? "{$record->purata}%" : '0%';
                                $tahun = $record->tahun?->tahunnilai ?: '-';
                                return "{$nama} ({$record->nokp}) - Tahun: {$tahun} [Markah: {$purata}]";
                            })
                            ->searchable()
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('asas')
                            ->label('Asas & Justifikasi Pertimbangan Panel PPSM')
                            ->description('Nyatakan pencapaian cemerlang, kepimpinan, komitmen dan sumbangan khas pegawai.')
                            ->placeholder('Contoh: Menunjukkan prestasi cemerlang berterusan, daya inisiatif tinggi dalam pendigitalan agensi, dan bebas daripada sebarang rekod integriti.')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('markah.pegawai.nama')
                    ->label('Nama Calon APC')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('markah.nokp')
                    ->label('No. K/P')
                    ->badge()
                    ->color('gray')
                    ->fontFamily('mono')
                    ->searchable(),

                Tables\Columns\TextColumn::make('markah.tahun.tahunnilai')
                    ->label('Tahun')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('markah.purata')
                    ->label('Markah LNPT')
                    ->state(fn (CatatApc $record) => $record->markah?->purata ? "{$record->markah->purata}%" : '-')
                    ->badge()
                    ->color('success')
                    ->sortable(query: fn (Builder $query, string $direction) => $query->join('tmarkah', 'tcatatapc.tmarkah_id', '=', 'tmarkah.id')->orderBy('tmarkah.purata', $direction)),

                Tables\Columns\TextColumn::make('markah.pegawai.ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('asas')
                    ->label('Asas Pertimbangan PPSM')
                    ->wrap()
                    ->limit(65)
                    ->searchable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('tahunnilai')
                    ->label('Tahun Penilaian')
                    ->options(TahunApc::pluck('tahunnilai', 'id'))
                    ->query(function (Builder $query, array $data) {
                        if ($val = $data['value'] ?? null) {
                            $query->whereHas('markah', fn ($q) => $q->where('tahunnilai', $val));
                        }
                    }),

                Tables\Filters\SelectFilter::make('kodptj')
                    ->label('Pusat Tanggungjawab (PTJ)')
                    ->options(KodPtj::pluck('ptj', 'kodptj'))
                    ->query(function (Builder $query, array $data) {
                        if ($val = $data['value'] ?? null) {
                            $query->whereHas('markah.pegawai', fn ($q) => $q->where('kodptj', $val));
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
            'index' => Pages\ListCatatApcs::route('/'),
            'create' => Pages\CreateCatatApc::route('/create'),
            'edit' => Pages\EditCatatApc::route('/{record}/edit'),
        ];
    }
}
