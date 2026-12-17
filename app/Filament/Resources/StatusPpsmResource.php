<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatusPpsmResource\Pages;
use App\Models\KodPtj;
use App\Models\Markah;
use App\Models\Pegawai;
use App\Models\StatusPpsm;
use App\Models\TahunApc;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class StatusPpsmResource extends Resource
{
    protected static ?string $model = StatusPpsm::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Persidangan PPSM & APC';
    protected static ?string $navigationLabel = 'Status Persidangan PPSM';
    protected static ?string $modelLabel = 'Status Persidangan';
    protected static ?string $pluralModelLabel = 'Status Persidangan PPSM';
    protected static ?int $navigationSort = 1;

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
        $query = parent::getEloquentQuery()->with(['ptj', 'tahun']);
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
                Forms\Components\Section::make('Maklumat Persidangan PPSM Agensi')
                    ->description('Penetapan status persidangan Panel Pembangunan Sumber Manusia mengikut Pusat Tanggungjawab.')
                    ->icon('heroicon-m-clipboard-document-list')
                    ->schema([
                        Forms\Components\Select::make('tahunapc')
                            ->label('Tahun APC')
                            ->options(function () {
                                return TahunApc::orderByDesc('tahunnilai')
                                    ->get()
                                    ->mapWithKeys(fn ($item) => [$item->id => "Saringan APC {$item->tahunapc} (Nilai {$item->tahunnilai})"]);
                            })
                            ->required()
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('kodptj')
                            ->label('Pusat Tanggungjawab (PTJ)')
                            ->options(KodPtj::pluck('ptj', 'kodptj'))
                            ->required()
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('status_ppsm')
                            ->label('Status Persidangan PPSM')
                            ->options([
                                '1' => 'Dalam Proses',
                                '2' => 'Selesai Bersidang',
                                '3' => 'Sedia Dicetak',
                            ])
                            ->default('1')
                            ->required()
                            ->native(false),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ptj.ptj')
                    ->label('Pusat Tanggungjawab (PTJ)')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('kodptj')
                    ->label('Kod PTJ')
                    ->badge()
                    ->color('gray')
                    ->fontFamily('mono')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tahun.tahunapc')
                    ->label('Tahun APC')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status_ppsm')
                    ->label('Status Persidangan')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ((string)$state) {
                        '1' => 'Dalam Proses',
                        '2' => 'Selesai Bersidang',
                        '3' => 'Sedia Dicetak',
                        default => $state ?: 'Tiada Status',
                    })
                    ->color(fn ($state): string => match ((string)$state) {
                        '1' => 'warning',
                        '2' => 'success',
                        '3' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('kuota_summary')
                    ->label('Kiraan Kuota 8% APC')
                    ->state(function (StatusPpsm $record): string {
                        $totalPegawai = Pegawai::where('kodptj', $record->kodptj)->count();
                        $kuotaMaksimum = max(1, (int) round($totalPegawai * 0.08));
                        $calonLayak = Markah::where('tahunnilai', $record->tahunapc)
                            ->where('calonapc', 'Y')
                            ->whereHas('pegawai', fn ($q) => $q->where('kodptj', $record->kodptj))
                            ->count();
                        $baki = max(0, $kuotaMaksimum - $calonLayak);
                        return "{$calonLayak} / {$kuotaMaksimum} Calon (Baki: {$baki})";
                    })
                    ->badge()
                    ->color('secondary'),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('tahunapc')
                    ->label('Tahun APC')
                    ->options(fn () => TahunApc::orderByDesc('tahunnilai')->pluck('tahunapc', 'id')),

                Tables\Filters\SelectFilter::make('status_ppsm')
                    ->label('Status Persidangan')
                    ->options([
                        '1' => 'Dalam Proses',
                        '2' => 'Selesai Bersidang',
                        '3' => 'Sedia Dicetak',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('setSelesai')
                    ->label('Sahkan Selesai')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (StatusPpsm $record) => $record->status_ppsm !== '2')
                    ->action(function (StatusPpsm $record) {
                        $record->update(['status_ppsm' => '2']);
                        Notification::make()
                            ->title('Status Dikemaskini')
                            ->body("Persidangan PPSM bagi {$record->ptj?->ptj} telah disahkan selesai.")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('bulkSelesai')
                        ->label('Tukar Status ke Selesai Bersidang')
                        ->icon('heroicon-m-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['status_ppsm' => '2'])),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStatusPpsms::route('/'),
            'create' => Pages\CreateStatusPpsm::route('/create'),
            'edit' => Pages\EditStatusPpsm::route('/{record}/edit'),
        ];
    }
}
