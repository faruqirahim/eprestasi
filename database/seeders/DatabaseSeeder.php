<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Cipta Peranan (Roles)
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $ppsmRole       = Role::firstOrCreate(['name' => 'Urus Setia PPSM']);
        $ptjRole        = Role::firstOrCreate(['name' => 'Pentadbir PTJ']);
        $penilaiRole    = Role::firstOrCreate(['name' => 'Pegawai Penilai']);

        // 2. Cipta Akaun Pentadbir Utama
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Pentadbir Utama e-Prestasi',
                'email' => 'admin@eprestasi.gov.my',
                'kodptj' => '420299',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($superAdminRole);

        // 3. Migrasi pengguna dari jadual legasi tlogin jika wujud
        if (DB::getSchemaBuilder()->hasTable('tlogin')) {
            $logins = DB::table('tlogin')->get();
            foreach ($logins as $login) {
                $username = trim($login->userid ?? '');
                if (empty($username)) continue;

                $email = $username . '@eprestasi.gov.my';
                $user = User::firstOrCreate(
                    ['username' => $username],
                    [
                        'name' => trim($login->nama ?? $username),
                        'email' => $email,
                        'kodptj' => trim($login->kodptj ?? ''),
                        'password' => Hash::make('password'),
                    ]
                );

                if ($login->profile_id == 3) {
                    $user->syncRoles([$superAdminRole]);
                } elseif ($login->profile_id == 1) {
                    $user->syncRoles([$ppsmRole]);
                } elseif ($login->profile_id == 6) {
                    $user->syncRoles([$ptjRole]);
                } else {
                    $user->syncRoles([$penilaiRole]);
                }
            }
        }
    }
}
