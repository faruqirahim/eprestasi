<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KodUnitResource\Pages;
use App\Models\KodBahagian;
use App\Models\KodUnit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KodUnitResource extends Resource
{
    protected static ?string $model = KodUnit::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-plus';
    protected static ?string $navigationGroup = 'Data Kawalan (Rujukan)';
    protected static ?string $navigationLabel = 'Parameter Unit';
    protected static ?string $modelLabel = 'Unit Penempatan';
    protected static ?string $pluralModelLabel = 'Senarai Parameter Unit';
    protected static ?int $navigationSort = 5;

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
                Forms\Components\Section::make('Maklumat Unit Penempatan')
                    ->description('Daftar unit atau stesen kerja dan kaitkan dengan Bahagian induk.')
                    ->schema([
                        Forms\Components\Select::make('kodbahagian')
                            ->label('Bahagian / Jabatan')
                            ->options(KodBahagian::pluck('bahagian', 'id'))
                            ->searchable()
                            ->required(),

                        Forms\Components\TextInput::make('unit')
                            ->label('Nama Unit')
                            ->maxLength(255)
                            ->placeholder('Cth: UNIT TEKNOLOGI MAKLUMAT')
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('unit')
                    ->label('Nama Unit Penempatan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('bahagian.bahagian')
                    ->label('Bahagian Induk')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->wrap(),
            ])
            ->defaultSort('unit', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('kodbahagian')
                    ->label('Tapis Bahagian')
                    ->options(KodBahagian::pluck('bahagian', 'id'))
                    ->searchable(),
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
            'index' => Pages\ManageKodUnits::route('/'),
        ];
    }
}
