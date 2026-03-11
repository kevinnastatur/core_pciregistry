<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Collect all permission values from config
        $allAccess = [];
        foreach (config('user-access.access') as $group) {
            foreach ($group['sub_module'] as $sub) {
                foreach ($sub['activities'] as $activity) {
                    $allAccess[] = $activity['value'];
                }
            }
        }

        $role = Role::create([
            'slug' => 'super-admin',
            'nama_jabatan' => 'Super Admin',
            'tipe_user' => 'Backend User',
            'keterangan' => 'Full access administrator',
            'hak_akses' => $allAccess,
        ]);

        User::create([
            'nama_lengkap' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('pciregistry123+'),
            'id_jabatan' => $role->id,
            'status' => true,
        ]);
    }
}
