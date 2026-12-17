<?php

namespace App\Filament\Pages;

use App\Filament\Resources\KodBahagianResource;
use App\Filament\Resources\KodCutiResource;
use App\Filament\Resources\KodJawatanResource;
use App\Filament\Resources\KodPtjResource;
use App\Filament\Resources\KodUnitResource;
use App\Filament\Resources\MajlisApcResource;
use App\Filament\Resources\TahunApcResource;
use App\Filament\Resources\TatatertibResource;
use App\Filament\Resources\UserResource;
use App\Models\AuditMarkah;
use App\Models\KodBahagian;
use App\Models\KodCuti;
use App\Models\KodJawatan;
use App\Models\KodPtj;
use App\Models\KodUnit;
use App\Models\TahunApc;
use App\Models\TahunApcTarikh;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class PusatPentadbiranSuperadmin extends Page
{
    use WithPagination;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationGroup = 'Pentadbiran Sistem';
    protected static ?string $navigationLabel = 'Pusat Kawalan Superadmin';
    protected static ?string $title = 'Pusat Kawalan Pentadbiran & Keselamatan Superadmin';
    protected static ?int $navigationSort = 1;

    public string $activeTab = 'pengguna';
    public string $searchUser = '';
    public string $filterRole = 'all';
    public string $filterPtj = 'all';

    // Password reset modal state
    public bool $showResetPasswordModal = false;
    public ?int $selectedUserId = null;
    public string $selectedUserName = '';
    public string $newPassword = '';

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public function updated($property): void
    {
        if (in_array($property, ['searchUser', 'filterRole', 'filterPtj'])) {
            $this->resetPage();
        }
    }

    public function openResetPasswordModal(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->selectedUserId = $user->id;
        $this->selectedUserName = $user->name . " ({$user->username})";
        $this->newPassword = '';
        $this->showResetPasswordModal = true;
    }

    public function closeResetPasswordModal(): void
    {
        $this->showResetPasswordModal = false;
        $this->selectedUserId = null;
        $this->selectedUserName = '';
        $this->newPassword = '';
    }

    public function saveNewPassword(): void
    {
        $this->validate([
            'newPassword' => 'required|min:6',
        ], [
            'newPassword.required' => 'Sila masukkan kata laluan baharu.',
            'newPassword.min' => 'Kata laluan mestilah sekurang-kurangnya 6 aksara.',
        ]);

        if ($this->selectedUserId) {
            $user = User::findOrFail($this->selectedUserId);
            $user->update([
                'password' => Hash::make($this->newPassword),
            ]);

            Notification::make()
                ->title('Kata Laluan Berjaya Dikemaskini')
                ->body("Kata laluan baharu bagi {$user->name} ({$user->username}) telah disimpan.")
                ->success()
                ->send();

            $this->closeResetPasswordModal();
        }
    }

    public function deleteUser(int $userId): void
    {
        if ($userId === auth()->id()) {
            Notification::make()
                ->title('Tindakan Ditolak')
                ->body('Anda tidak dibenarkan menghapus akaun anda sendiri.')
                ->danger()
                ->send();
            return;
        }

        $user = User::findOrFail($userId);
        if ($user->username === 'admin') {
            Notification::make()
                ->title('Tindakan Ditolak')
                ->body('Akaun sistem utama "admin" tidak boleh dihapuskan.')
                ->danger()
                ->send();
            return;
        }

        $name = $user->name;
        $user->delete();

        Notification::make()
            ->title('Pengguna Berjaya Dihapuskan')
            ->body("Akaun kakitangan {$name} telah dikeluarkan dari sistem.")
            ->warning()
            ->send();
    }

    public function getUsersProperty()
    {
        $query = User::with(['roles', 'ptj']);

        if (!empty($this->searchUser)) {
            $s = '%' . $this->searchUser . '%';
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', $s)
                  ->orWhere('username', 'like', $s)
                  ->orWhere('email', 'like', $s);
            });
        }

        if ($this->filterPtj !== 'all') {
            $query->where('kodptj', $this->filterPtj);
        }

        if ($this->filterRole !== 'all') {
            $query->whereHas('roles', function ($q) {
                $q->where('name', $this->filterRole);
            });
        }

        return $query->orderBy('name', 'asc')->paginate(15);
    }

    protected function getViewData(): array
    {
        $roleCounts = [
            'superadmin' => User::role('Super Admin')->count(),
            'urus_setia' => User::role('Urus Setia PPSM')->count(),
            'pentadbir_ptj' => User::role('Pentadbir PTJ')->count(),
            'penilai' => User::role('Pegawai Penilai')->count(),
        ];

        $paramCounts = [
            'ptj' => KodPtj::count(),
            'tahun_apc' => TahunApc::count(),
            'majlis_apc' => TahunApcTarikh::count(),
            'jawatan' => KodJawatan::count(),
            'bahagian' => KodBahagian::count(),
            'unit' => KodUnit::count(),
            'cuti' => KodCuti::count(),
            'tatatertib' => DB::table('kod_akta')->count() + DB::table('kod_hukuman')->count() + DB::table('kod_kesalahan')->count() + DB::table('kod_status')->count(),
        ];

        $recentAudits = AuditMarkah::orderBy('id', 'desc')->take(10)->get();

        return [
            'users' => $this->getUsersProperty(),
            'totalUsers' => User::count(),
            'roleCounts' => $roleCounts,
            'paramCounts' => $paramCounts,
            'recentAudits' => $recentAudits,
            'rolesList' => Role::all(),
            'ptjList' => KodPtj::all(),
            'urls' => [
                'user_create' => UserResource::getUrl('create'),
                'user_index' => UserResource::getUrl('index'),
                'ptj_index' => KodPtjResource::getUrl('index'),
                'ptj_create' => KodPtjResource::getUrl('create'),
                'tahun_index' => TahunApcResource::getUrl('index'),
                'tahun_create' => TahunApcResource::getUrl('create'),
                'majlis_index' => MajlisApcResource::getUrl('index'),
                'majlis_create' => MajlisApcResource::getUrl('create'),
                'jawatan_index' => KodJawatanResource::getUrl('index'),
                'bahagian_index' => KodBahagianResource::getUrl('index'),
                'unit_index' => KodUnitResource::getUrl('index'),
                'cuti_index' => KodCutiResource::getUrl('index'),
                'tatatertib_index' => TatatertibResource::getUrl('index'),
            ],
        ];
    }

    protected static string $view = 'filament.pages.pusat-pentadbiran-superadmin';
}
