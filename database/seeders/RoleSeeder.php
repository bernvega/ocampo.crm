<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $roles = [
            [
                'name' => 'Administrador',
                'slug' => 'administrador',
            ],
            [
                'name' => 'Gerencia',
                'slug' => 'gerencia',
            ],
            [
                'name' => 'Supervisor',
                'slug' => 'supervisor',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }

    }
}
