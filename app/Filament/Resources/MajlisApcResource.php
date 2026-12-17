<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MajlisApcResource\Pages;
use App\Models\KodPtj;
use App\Models\TahunApc;
use App\Models\TahunApcTarikh;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MajlisApcResource extends Resource
{
    protected static ?string $model = TahunApcTarikh::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Persidangan PPSM & APC';
    protected static ?string $navigationLabel = 'Majlis & Persidangan APC';
    protected static ?string $modelLabel = 'Jadual Majlis & Persidangan';
    protected static ?string $pluralModelLabel = 'Jadual Majlis & Persidangan APC';
    protected static ?int $navigationSort = 3;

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
        $query = parent::getEloquentQuery()->with(['tahunApc', 'ptj']);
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
                Forms\Components\Section::make('Sesi Penilaian & Siri Persidangan')
                    ->description('Penetapan tahun penilaian, siri persidangan PPSM dan agensi terlibat.')
                    ->icon('heroicon-m-calendar')
                    ->schema([
                        Forms\Components\Select::make('ttahunapc_id')
                            ->label('Tahun Penilaian')
                            ->relationship('tahunApc', 'tahunnilai')
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('persidangan')
                            ->label('Siri Persidangan PPSM')
                            ->options([
                                1 => 'Persidangan Siri 1',
                                2 => 'Persidangan Siri 2',
                                3 => 'Persidangan Siri 3',
                                4 => 'Persidangan Siri 4',
                            ])
                            ->default(1)
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('kodptj')
                            ->label('Pusat Tanggungjawab (PTJ)')
                            ->options(KodPtj::pluck('ptj', 'kodptj'))
                            ->searchable()
                            ->required(),
                    ])->columns(['default' => 1, 'sm' => 3]),

                Forms\Components\Section::make('Surat Hebahan & Rujukan Fail')
                    ->description('Rujukan rasmi surat pekeliling persidangan dan hebahan keputusan.')
                    ->icon('heroicon-m-document-text')
                    ->schema([
                        Forms\Components\TextInput::make('rujukanfail')
                            ->label('No. Rujukan Fail')
                            ->placeholder('Cth: JKNPs.(S).500-7/1/1')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('bilsurat')
                            ->label('Bilangan Surat')
                            ->placeholder('Cth: (2)')
                            ->maxLength(6),

                        Forms\Components\DatePicker::make('tkhsurat')
                            ->label('Tarikh Surat')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\TextInput::make('rujsuratjemputan')
                            ->label('No. Rujukan Surat Jemputan Penerima')
                            ->placeholder('Cth: JKNPs.(S).500-7/1/1 Jld. 2')
                            ->maxLength(50),
                    ])->columns(['default' => 1, 'sm' => 2]),

                Forms\Components\Section::make('Persidangan Panel PPSM & Majlis Penganugerahan APC')
                    ->description('Tarikh persidangan pemilihan serta perancangan majlis anugerah rasmi.')
                    ->icon('heroicon-m-trophy')
                    ->schema([
                        Forms\Components\DatePicker::make('tkhsidang')
                            ->label('Tarikh Persidangan PPSM')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\DatePicker::make('tkhraptai')
                            ->label('Tarikh Raptai Majlis')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\DatePicker::make('tkhapc')
                            ->label('Tarikh Majlis Penganugerahan APC')
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        Forms\Components\TextInput::make('tempatapc')
                            ->label('Lokasi / Tempat Majlis')
                            ->placeholder('Cth: Dewan Utama Kompleks Pentadbiran Kerajaan')
                            ->maxLength(100),
                    ])->columns(['default' => 1, 'sm' => 2]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tahunApc.tahunnilai')
                    ->label('Tahun Penilaian')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                Tables\Columns\TextColumn::make('persidangan')
                    ->label('Siri Persidangan')
                    ->state(fn (TahunApcTarikh $record) => "Siri {$record->persidangan}")
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('rujukanfail')
                    ->label('No. Rujukan Fail')
                    ->fontFamily('mono')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tkhsidang')
                    ->label('Tarikh Sidang PPSM')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tkhapc')
                    ->label('Tarikh Majlis APC')
                    ->date('d/m/Y')
                    ->placeholder('Belum Ditetapkan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tempatapc')
                    ->label('Lokasi Majlis')
                    ->placeholder('Belum Ditetapkan')
                    ->wrap(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('ttahunapc_id')
                    ->label('Tahun Penilaian')
                    ->relationship('tahunApc', 'tahunnilai'),

                Tables\Filters\SelectFilter::make('kodptj')
                    ->label('Pusat Tanggungjawab (PTJ)')
                    ->options(KodPtj::pluck('ptj', 'kodptj'))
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
            'index' => Pages\ListMajlisApcs::route('/'),
            'create' => Pages\CreateMajlisApc::route('/create'),
            'edit' => Pages\EditMajlisApc::route('/{record}/edit'),
        ];
    }
}
