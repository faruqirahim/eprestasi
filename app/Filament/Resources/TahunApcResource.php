<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TahunApcResource\Pages;
use App\Models\TahunApc;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TahunApcResource extends Resource
{
    protected static ?string $model = TahunApc::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Penilaian Prestasi (LNPT)';
    protected static ?string $navigationLabel = 'Tahun Penilaian & APC';
    protected static ?string $modelLabel = 'Tahun Penilaian';
    protected static ?string $pluralModelLabel = 'Tahun Penilaian & APC';
    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isSuperAdmin() || $user->isUrusSetia());
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Ketetapan Tahun Penilaian')
                    ->description('Tahun penilaian LNPT dan penganugerahan APC.')
                    ->schema([
                        Forms\Components\TextInput::make('tahunnilai')
                            ->label('Tahun Nilaian (LNPT)')
                            ->required()
                            ->numeric()
                            ->placeholder('Cth: 2024'),

                        Forms\Components\TextInput::make('tahunapc')
                            ->label('Tahun Penganugerahan APC')
                            ->required()
                            ->numeric()
                            ->placeholder('Cth: 2025'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tahunnilai')
                    ->label('Tahun Nilaian (LNPT)')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('tahunapc')
                    ->label('Tahun Penganugerahan APC')
                    ->badge()
                    ->color('success')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('markah_count')
                    ->label('Bilangan Rekod Prestasi')
                    ->counts('markah')
                    ->badge()
                    ->color('info'),
            ])
            ->defaultSort('tahunnilai', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListTahunApcs::route('/'),
            'create' => Pages\CreateTahunApc::route('/create'),
            'edit' => Pages\EditTahunApc::route('/{record}/edit'),
        ];
    }
}
