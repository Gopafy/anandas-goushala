<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Passwords come from ADMIN_SEED_PASSWORD / SUPERADMIN_SEED_PASSWORD in .env.
     * If unset, a random one is generated and shown once. Existing users keep
     * their current password (never overwritten on re-seed).
     */
    public function run(): void
    {
        $this->seedUser('admin@anandasgoushala.org', 'Anandas Admin', 'admin', env('ADMIN_SEED_PASSWORD'));
        $this->seedUser('superadmin@anandasgoushala.org', 'Anandas Super Admin', 'super_admin', env('SUPERADMIN_SEED_PASSWORD'));
    }

    private function seedUser(string $email, string $name, string $role, ?string $password): void
    {
        if (DB::table('users')->where('email', $email)->exists()) {
            $this->command->info("• {$email} already exists — password left unchanged.");
            return;
        }

        $generated = false;
        if (!$password) {
            $password = Str::password(20);
            $generated = true;
        }

        DB::table('users')->insert([
            'name'       => $name,
            'email'      => $email,
            'password'   => Hash::make($password),
            'role'       => $role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("✓ {$role} created: {$email}");
        if ($generated) {
            $this->command->warn("  Generated password (shown once): {$password}");
        }
    }
}
