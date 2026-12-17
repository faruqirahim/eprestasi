<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditMarkahResource\Pages;
use App\Models\AuditMarkah;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AuditMarkahResource extends Resource
{
    protected static ?string $model = AuditMarkah::class;

    protected static ?string $navigationIcon = 'heroicon-o-finger-print';
    protected static ?string $navigationGroup = 'Pentadbiran Sistem';
    protected static ?string $navigationLabel = 'Jejak Audit Pindaan Markah';
    protected static ?string $modelLabel = 'Log Audit';
    protected static ?string $pluralModelLabel = 'Jejak Audit Pindaan Markah';
    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia());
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
        return parent::getEloquentQuery()
            ->with(['pegawai.ptj', 'user'])
            ->whereNotNull('currmarkahp1')
            ->orWhereNotNull('currmarkahp2');
    }

    public static function form(Form $form): Form
    {
        return $form;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('stamp')
                    ->label('Tarikh & Masa')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->fontFamily('mono'),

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

                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('pindaan_p1')
                    ->label('Pindaan Markah PPP (P1)')
                    ->state(function (AuditMarkah $record) {
                        $prev = $record->prevmarkahp1 ? "{$record->prevmarkahp1}%" : '0%';
                        $curr = $record->currmarkahp1 ? "{$record->currmarkahp1}%" : '0%';
                        return "{$prev} → {$curr}";
                    })
                    ->badge()
                    ->color(fn ($record) => $record->prevmarkahp1 != $record->currmarkahp1 ? 'warning' : 'gray'),

                Tables\Columns\TextColumn::make('pindaan_p2')
                    ->label('Pindaan Markah PPK (P2)')
                    ->state(function (AuditMarkah $record) {
                        $prev = $record->prevmarkahp2 ? "{$record->prevmarkahp2}%" : '0%';
                        $curr = $record->currmarkahp2 ? "{$record->currmarkahp2}%" : '0%';
                        return "{$prev} → {$curr}";
                    })
                    ->badge()
                    ->color(fn ($record) => $record->prevmarkahp2 != $record->currmarkahp2 ? 'warning' : 'gray'),

                Tables\Columns\TextColumn::make('pindaan_calon')
                    ->label('Status APC')
                    ->state(function (AuditMarkah $record) {
                        $prev = $record->prevcalon ?: '-';
                        $curr = $record->currcalon ?: '-';
                        return "{$prev} → {$curr}";
                    })
                    ->badge()
                    ->color(fn ($record) => $record->prevcalon != $record->currcalon ? 'danger' : 'gray'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pencatat / Pengguna')
                    ->state(fn (AuditMarkah $record) => $record->user?->name ?: "ID: {$record->userid}")
                    ->badge()
                    ->color('primary'),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('tahun')
                    ->label('Tahun Penilaian')
                    ->options(fn () => AuditMarkah::whereNotNull('tahun')->distinct()->pluck('tahun', 'tahun')->toArray()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAuditMarkahs::route('/'),
        ];
    }
}
