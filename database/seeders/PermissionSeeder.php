<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    
        $permissions = [
            [
                'name' => 'Ver usuarios',
                'slug' => 'users.view',
                'group' => 'Usuarios',
            ],
            [
                'name' => 'Crear usuarios',
                'slug' => 'users.create',
                'group' => 'Usuarios',
            ],
            [
                'name' => 'Editar usuarios',
                'slug' => 'users.edit',
                'group' => 'Usuarios',
            ],
            [
                'name' => 'Eliminar usuarios',
                'slug' => 'users.delete',
                'group' => 'Usuarios',
            ],
            [
                'name' => 'Autorizar usuarios',
                'slug' => 'users.authorize',
                'group' => 'Usuarios',
            ],
            [
                'name' => 'Asignar portafolios a usuarios',
                'slug' => 'users.buckets',
                'group' => 'Usuarios',
            ],
            [
                'name' => 'Ver desempeño usuarios',
                'slug' => 'users.performance',
                'group' => 'Usuarios',
            ],

            
            [
                'name' => 'Ver roles',
                'slug' => 'roles.view',
                'group' => 'Roles',
            ],
            [
                'name' => 'Crear roles',
                'slug' => 'roles.create',
                'group' => 'Roles',
            ],
            [
                'name' => 'Editar roles',
                'slug' => 'roles.edit',
                'group' => 'Roles',
            ],
            [
                'name' => 'Eliminar roles',
                'slug' => 'roles.delete',
                'group' => 'Roles',
            ],
            [
                'name' => 'Administrar permisos de roles',
                'slug' => 'roles.permissions',
                'group' => 'Roles'
            ],

            [
                'name' => 'Ver empleados',
                'slug' => 'employees.view',
                'group' => 'Empleados',
            ],
            [
                'name' => 'Crear empleado',
                'slug' => 'employees.create',
                'group' => 'Empleados',
            ],
            [
                'name' => 'Editar empleado',
                'slug' => 'employees.edit',
                'group' => 'Empleados',
            ],
            [
                'name' => 'Eliminar empleados',
                'slug' => 'employees.delete',
                'group' => 'Empleados',
            ],

            [
                'name' => 'Ver buscar cuentas',
                'slug' => 'finder',
                'group' => 'General',
            ],

            [
                'name' => 'Ver portafolios',
                'slug' => 'buckets.view',
                'group' => 'Portafolios',
            ],
            [
                'name' => 'Crear portafolios',
                'slug' => 'buckets.create',
                'group' => 'Portafolios',
            ],
            [
                'name' => 'Editar portafolios',
                'slug' => 'buckets.edit',
                'group' => 'Portafolios',
            ],
            [
                'name' => 'Eliminar portafolios',
                'slug' => 'buckets.delete',
                'group' => 'Portafolios',
            ],
            // Servidores de telefonía
            [
                'name' => 'Ver servidores',
                'slug' => 'telephony-servers.view',
                'group' => 'Servidores',
            ],
            [
                'name' => 'Crear portafolios',
                'slug' => 'telephony-servers.create',
                'group' => 'Servidores',
            ],
            [
                'name' => 'Editar servidores',
                'slug' => 'telephony-servers.edit',
                'group' => 'Servidores',
            ],
            [
                'name' => 'Eliminar portafolios',
                'slug' => 'telephony-servers.delete',
                'group' => 'Servidores',
            ],
            // Lista negra
            [
                'name' => 'Ver blacklist',
                'slug' => 'blacklist.view',
                'group' => 'Blacklist',
            ],
            [
                'name' => 'Crear blacklist',
                'slug' => 'blacklist.create',
                'group' => 'Blacklist',
            ],
            [
                'name' => 'Editar blacklist',
                'slug' => 'blacklist.edit',
                'group' => 'Blacklist',
            ],
            [
                'name' => 'Eliminar blacklist',
                'slug' => 'blacklist.delete',
                'group' => 'Blacklist',
            ],
            [
                'name' => 'Ejecutar búsqueda en PBX',
                'slug' => 'blacklist.finder-pbx',
                'group' => 'Blacklist',
            ],
            [
                'name' => 'Ejecutar búsqueda en buckets',
                'slug' => 'blacklist.finder-server',
                'group' => 'Blacklist',
            ],
            [
                'name' => 'Eliminar blacklist en PBX',
                'slug' => 'blacklist.delete-pbx',
                'group' => 'Blacklist',
            ],
            [
                'name' => 'Eliminar blacklist en buckets',
                'slug' => 'blacklist.delete-server',
                'group' => 'Blacklist',
            ],

        ];


        foreach ($permissions as $permission) {
            Log::info($permission);
            Permission::updateOrCreate(
                [
                    'slug' => $permission['slug'],
                    'name' => $permission['name'],
                    'group' => $permission['group']
                ],
            );
        }
                
    }
}
