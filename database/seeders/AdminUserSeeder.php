<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@anandasgoushala.org'],
            [
                'name'       => 'Anandas Admin',
                'email'      => 'admin@anandasgoushala.org',
                'password'   => Hash::make('Anandas@2025'),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'superadmin@anandasgoushala.org'],
            [
                'name'       => 'Anandas Super Admin',
                'email'      => 'superadmin@anandasgoushala.org',
                'password'   => Hash::make('SuperAnandas@2025'),
                'role'       => 'super_admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $this->command->info('✓ Admin user created: admin@anandasgoushala.org / Anandas@2025');
        $this->command->info('✓ Super Admin user created: superadmin@anandasgoushala.org / SuperAnandas@2025');
    }
}
