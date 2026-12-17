<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KodPtjResource\Pages;
use App\Models\KodPtj;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KodPtjResource extends Resource
{
    protected static ?string $model = KodPtj::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationGroup = 'Data Kawalan (Rujukan)';
    protected static ?string $navigationLabel = 'Pusat Tanggungjawab (PTJ)';
    protected static ?string $modelLabel = 'PTJ / Agensi';
    protected static ?string $pluralModelLabel = 'Senarai PTJ / Agensi';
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
                Forms\Components\Section::make('Maklumat Pusat Tanggungjawab')
                    ->description('Daftar atau kemaskini kod dan perincian agensi / PTJ.')
                    ->icon('heroicon-m-building-office')
                    ->schema([
                        Forms\Components\TextInput::make('kodptj')
                            ->label('Kod PTJ')
                            ->required()
                            ->maxLength(6)
                            ->unique(ignoreRecord: true)
                            ->placeholder('Cth: 420299'),

                        Forms\Components\TextInput::make('ptj')
                            ->label('Nama PTJ / Agensi')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->placeholder('Cth: IBU PEJABAT JABATAN KESIHATAN NEGERI'),

                        Forms\Components\TextInput::make('ketuaptj')
                            ->label('Nama Ketua PTJ')
                            ->maxLength(255)
                            ->placeholder('Nama penuh Pengarah / Ketua Jabatan'),

                        Forms\Components\TextInput::make('nokp_ketuaptj')
                            ->label('No. K/P Ketua PTJ')
                            ->maxLength(12)
                            ->placeholder('Tanpa sengkang (-)'),

                        Forms\Components\TextInput::make('email')
                            ->label('Emel Rasmi')
                            ->email()
                            ->maxLength(255)
                            ->placeholder('agensi@moh.gov.my'),

                        Forms\Components\TextInput::make('BilStaff')
                            ->label('Bilangan Perjawatan (Waran)')
                            ->numeric()
                            ->default(0),

                        Forms\Components\Textarea::make('alamat')
                            ->label('Alamat Surat Menyurat')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kodptj')
                    ->label('Kod PTJ')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Kod PTJ disalin!'),

                Tables\Columns\TextColumn::make('ptj')
                    ->label('Nama PTJ / Agensi')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('ketuaptj')
                    ->label('Ketua Jabatan')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('BilStaff')
                    ->label('Bil. Staf')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Emel')
                    ->icon('heroicon-m-envelope')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('kodptj', 'asc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListKodPtjs::route('/'),
            'create' => Pages\CreateKodPtj::route('/create'),
            'edit' => Pages\EditKodPtj::route('/{record}/edit'),
        ];
    }
}
