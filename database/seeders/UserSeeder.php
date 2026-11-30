<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class UserSeeder  extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = Role::pluck('id', 'role_name');

        // Password hanya di-set saat akun pertama dibuat; seed ulang tidak mengubah akun yang ada.
        foreach (['Admin', 'Supervisor', 'Staff'] as $name) {
            $fromEnv = $name === 'Admin' ? config('app.seed_admin_password') : null;
            $password = $fromEnv ?: Str::random(16);

            $user = User::firstOrCreate(
                ['user_name' => $name],
                ['password' => Hash::make($password), 'role_id' => $roles[$name]]
            );

            // Cetak hanya password acak dari akun yang baru dibuat; password dari env tidak dicetak.
            if ($user->wasRecentlyCreated && ! $fromEnv) {
                $this->command?->warn("Password {$name} (hanya ditampilkan sekali): {$password}");
            }
        }
    }
}
