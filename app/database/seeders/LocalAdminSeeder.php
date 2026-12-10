<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class LocalAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Demo credentials must never be provisioned in staging or production.
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        DB::transaction(function () {
            $adminRole = Role::findOrCreate('admin', 'web');
            Role::findOrCreate('editor', 'web');

            // Preserve the password and profile when the account already exists.
            $admin = User::firstOrCreate(
                ['email' => 'admin@quananta.com'],
                ['name' => 'Quananta Admin', 'password' => 'password'],
            );

            $admin->assignRole($adminRole);
        });
    }
}
