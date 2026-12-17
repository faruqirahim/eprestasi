<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\KodPtj;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Pentadbiran Sistem';
    protected static ?string $navigationLabel = 'Pengguna & Peranan (RBAC)';
    protected static ?string $modelLabel = 'Pengguna';
    protected static ?string $pluralModelLabel = 'Pengguna Sistem';
    protected static ?int $navigationSort = 2;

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
                Forms\Components\Section::make('Maklumat Akaun & Hak Capaian')
                    ->description('Daftar atau kemaskini akaun kakitangan, pusat tanggungjawab (PTJ), dan peranan capaian sistem.')
                    ->icon('heroicon-m-key')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Penuh')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Cth: AHMAD BIN ABDULLAH'),

                        Forms\Components\TextInput::make('username')
                            ->label('Katanama (Username)')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->placeholder('Cth: ahmad88')
                            ->alphaDash(),

                        Forms\Components\TextInput::make('email')
                            ->label('Alamat Emel')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->placeholder('Cth: ahmad@moh.gov.my'),

                        Forms\Components\Select::make('kodptj')
                            ->label('Pusat Tanggungjawab (PTJ)')
                            ->options(KodPtj::pluck('ptj', 'kodptj'))
                            ->searchable()
                            ->placeholder('Pilih PTJ kakitangan')
                            ->helperText('Wajib bagi peranan Pentadbir PTJ untuk kawalan capaian rekod agensi.'),

                        Forms\Components\Select::make('roles')
                            ->label('Peranan Pengguna (Roles)')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->required()
                            ->helperText('Tentukan peranan hak capaian (RBAC): Super Admin, Urus Setia PPSM, Pentadbir PTJ, atau Pegawai Penilai.')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('password')
                            ->label('Kata Laluan')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->minLength(6)
                            ->maxLength(255)
                            ->placeholder('Biarkan kosong jika tidak menukar kata laluan')
                            ->helperText(fn (string $operation): string => $operation === 'create' ? 'Minimum 6 aksara.' : 'Biarkan kosong jika tidak mahu mengubah kata laluan sedia ada.')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['roles', 'ptj']))
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Pengguna')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (User $record): string => $record->email ?? '-'),

                Tables\Columns\TextColumn::make('username')
                    ->label('Katanama')
                    ->badge()
                    ->color('gray')
                    ->fontFamily('mono')
                    ->searchable(),

                Tables\Columns\TextColumn::make('ptj.ptj')
                    ->label('PTJ / Agensi')
                    ->badge()
                    ->color('info')
                    ->default(fn (User $record) => $record->kodptj ? "Kod: {$record->kodptj}" : 'Semua (HQ)')
                    ->searchable(),

                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Peranan (Roles)')
                    ->badge()
                    ->colors([
                        'danger' => 'Super Admin',
                        'warning' => 'Urus Setia PPSM',
                        'info' => 'Pentadbir PTJ',
                        'success' => 'Pegawai Penilai',
                    ])
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tarikh Daftar')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('roles')
                    ->label('Tapis Peranan')
                    ->relationship('roles', 'name')
                    ->preload(),

                Tables\Filters\SelectFilter::make('kodptj')
                    ->label('Tapis PTJ')
                    ->options(KodPtj::pluck('ptj', 'kodptj'))
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->slideOver(),

                Tables\Actions\Action::make('resetPassword')
                    ->label('Tukar Kata Laluan')
                    ->icon('heroicon-m-key')
                    ->color('warning')
                    ->modalHeading(fn (User $record) => "Tukar Kata Laluan: {$record->name}")
                    ->modalDescription('Masukkan kata laluan baharu untuk pengguna ini. Pengguna boleh log masuk serta-merta menggunakan kata laluan baharu.')
                    ->modalWidth('md')
                    ->form([
                        Forms\Components\TextInput::make('new_password')
                            ->label('Kata Laluan Baharu')
                            ->password()
                            ->required()
                            ->minLength(6)
                            ->placeholder('Minimum 6 aksara'),
                    ])
                    ->action(function (User $record, array $data) {
                        $record->update([
                            'password' => Hash::make($data['new_password']),
                        ]);

                        Notification::make()
                            ->title('Kata Laluan Berjaya Ditukar')
                            ->body("Kata laluan baharu bagi {$record->name} ({$record->username}) telah dikemaskini.")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\DeleteAction::make()
                    ->hidden(fn (User $record) => $record->id === auth()->id() || $record->username === 'admin'),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
