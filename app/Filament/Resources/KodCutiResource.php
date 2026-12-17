<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KodCutiResource\Pages;
use App\Models\KodCuti;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KodCutiResource extends Resource
{
    protected static ?string $model = KodCuti::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationGroup = 'Data Kawalan (Rujukan)';
    protected static ?string $navigationLabel = 'Parameter Jenis Cuti';
    protected static ?string $modelLabel = 'Jenis Cuti';
    protected static ?string $pluralModelLabel = 'Senarai Jenis Cuti';
    protected static ?int $navigationSort = 6;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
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
                Forms\Components\Section::make('Maklumat Jenis Cuti')
                    ->description('Daftar kod singkatan dan perihalan jenis cuti perkhidmatan kakitangan.')
                    ->schema([
                        Forms\Components\TextInput::make('kodcuti')
                            ->label('Kod Cuti')
                            ->required()
                            ->maxLength(2)
                            ->unique(ignoreRecord: true)
                            ->placeholder('Cth: CR / CS')
                            ->extraInputAttributes(['style' => 'text-transform: uppercase']),

                        Forms\Components\TextInput::make('cuti')
                            ->label('Keterangan Jenis Cuti')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('Cth: Cuti Rehat / Cuti Sakit'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kodcuti')
                    ->label('Kod Singkatan')
                    ->badge()
                    ->color('warning')
                    ->fontFamily('mono')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('cuti')
                    ->label('Keterangan Jenis Cuti')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
            ])
            ->defaultSort('cuti', 'asc')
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
            'index' => Pages\ManageKodCutis::route('/'),
        ];
    }
}
