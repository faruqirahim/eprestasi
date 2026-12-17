<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'username',
        'email',
        'kodptj',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('Super Admin') || $this->username === 'admin' || $this->username === 'superadmin';
    }

    public function isUrusSetia(): bool
    {
        return $this->isSuperAdmin() || $this->hasRole('Urus Setia PPSM');
    }

    public function isPentadbirPtj(): bool
    {
        return $this->hasRole('Pentadbir PTJ');
    }

    public function isPenilai(): bool
    {
        return $this->hasRole('Pegawai Penilai');
    }

    public function ptj(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(KodPtj::class, 'kodptj', 'kodptj');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
