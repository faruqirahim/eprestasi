<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KodBahagianResource\Pages;
use App\Models\KodBahagian;
use App\Models\KodPtj;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KodBahagianResource extends Resource
{
    protected static ?string $model = KodBahagian::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder-open';
    protected static ?string $navigationGroup = 'Data Kawalan (Rujukan)';
    protected static ?string $navigationLabel = 'Parameter Bahagian';
    protected static ?string $modelLabel = 'Bahagian';
    protected static ?string $pluralModelLabel = 'Senarai Parameter Bahagian';
    protected static ?int $navigationSort = 4;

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
                Forms\Components\Section::make('Maklumat Bahagian / Jabatan')
                    ->description('Daftar bahagian pentadbiran dan kaitkan dengan Pusat Tanggungjawab (PTJ).')
                    ->schema([
                        Forms\Components\Select::make('kodptj')
                            ->label('Pusat Tanggungjawab (PTJ)')
                            ->options(KodPtj::pluck('ptj', 'kodptj'))
                            ->searchable()
                            ->required(),

                        Forms\Components\TextInput::make('bahagian')
                            ->label('Nama Bahagian / Cawangan')
                            ->maxLength(255)
                            ->placeholder('Cth: BAHAGIAN KESIHATAN AWAM')
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('bahagian')
                    ->label('Bahagian / Jabatan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('info')
                    ->searchable(),

                Tables\Columns\TextColumn::make('units_count')
                    ->counts('units')
                    ->label('Bilangan Unit')
                    ->badge()
                    ->color('gray'),
            ])
            ->defaultSort('bahagian', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('kodptj')
                    ->label('Tapis PTJ')
                    ->options(KodPtj::pluck('ptj', 'kodptj'))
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
            'index' => Pages\ManageKodBahagians::route('/'),
        ];
    }
}
