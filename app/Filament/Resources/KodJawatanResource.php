<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KodJawatanResource\Pages;
use App\Models\KodJawatan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KodJawatanResource extends Resource
{
    protected static ?string $model = KodJawatan::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Data Kawalan (Rujukan)';
    protected static ?string $navigationLabel = 'Parameter Jawatan';
    protected static ?string $modelLabel = 'Jawatan';
    protected static ?string $pluralModelLabel = 'Senarai Parameter Jawatan';
    protected static ?int $navigationSort = 3;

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
                Forms\Components\Section::make('Maklumat Parameter Jawatan')
                    ->description('Daftar kod dan nama skim jawatan perkhidmatan kakitangan.')
                    ->schema([
                        Forms\Components\TextInput::make('kodjawatan')
                            ->label('Kod Jawatan')
                            ->maxLength(10)
                            ->placeholder('Cth: N19 / UD41')
                            ->required(),

                        Forms\Components\TextInput::make('jawatan')
                            ->label('Nama Skim / Jawatan Perkhidmatan')
                            ->maxLength(200)
                            ->placeholder('Cth: PEMBANTU TADBIR (PERKERANIAN/OPERASI)')
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kodjawatan')
                    ->label('Kod Jawatan')
                    ->badge()
                    ->color('primary')
                    ->fontFamily('mono')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('jawatan')
                    ->label('Nama Skim / Jawatan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),
            ])
            ->defaultSort('jawatan', 'asc')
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
            'index' => Pages\ManageKodJawatans::route('/'),
        ];
    }
}
