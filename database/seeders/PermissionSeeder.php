<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // PERMISOS DE MODULOS DEL SISTEMA (visibilidad en el menu)
        Permission::firstOrCreate(['name' => 'menu.seguridad', 'guard_name' => 'web', 'description' => 'Visibilidad menú', 'module_key' => 'menu']);
        Permission::firstOrCreate(['name' => 'menu.catalogo', 'guard_name' => 'web', 'description' => 'Visibilidad menú', 'module_key' => 'menu']);

        // PERMISOS DE SEGURIDAD
        Permission::firstOrCreate(['name' => 'module.index', 'guard_name' => 'web', 'description' => 'Leer Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'module.store', 'guard_name' => 'web', 'description' => 'Crear Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'module.update', 'guard_name' => 'web', 'description' => 'Actualizar Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'module.delete', 'guard_name' => 'web', 'description' => 'Eliminar Registros', 'module_key' => 'seg']);

        Permission::firstOrCreate(['name' => 'permission.index', 'guard_name' => 'web', 'description' => 'Leer Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'permission.store', 'guard_name' => 'web', 'description' => 'Crear Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'permission.update', 'guard_name' => 'web', 'description' => 'Actualizar Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'permission.delete', 'guard_name' => 'web', 'description' => 'Eliminar Registros', 'module_key' => 'seg']);

        Permission::firstOrCreate(['name' => 'role.index', 'guard_name' => 'web', 'description' => 'Leer Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'role.store', 'guard_name' => 'web', 'description' => 'Crear Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'role.update', 'guard_name' => 'web', 'description' => 'Actualizar Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'role.delete', 'guard_name' => 'web', 'description' => 'Eliminar Registros', 'module_key' => 'seg']);

        Permission::firstOrCreate(['name' => 'user.index', 'guard_name' => 'web', 'description' => 'Leer Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'user.store', 'guard_name' => 'web', 'description' => 'Crear Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'user.update', 'guard_name' => 'web', 'description' => 'Actualizar Registros', 'module_key' => 'seg']);
        Permission::firstOrCreate(['name' => 'user.delete', 'guard_name' => 'web', 'description' => 'Eliminar Registros', 'module_key' => 'seg']);

        // CATALOGOS
        Permission::firstOrCreate(['name' => 'incidentType.index', 'guard_name' => 'web', 'description' => 'Leer Registros', 'module_key' => 'cat']);
        Permission::firstOrCreate(['name' => 'incidentType.store', 'guard_name' => 'web', 'description' => 'Crear Registros', 'module_key' => 'cat']);
        Permission::firstOrCreate(['name' => 'incidentType.update', 'guard_name' => 'web', 'description' => 'Actualizar Registros', 'module_key' => 'cat']);
        Permission::firstOrCreate(['name' => 'incidentType.delete', 'guard_name' => 'web', 'description' => 'Eliminar Registros', 'module_key' => 'cat']);

        Permission::firstOrCreate(['name' => 'incident.index', 'guard_name' => 'web', 'description' => 'Leer Registros', 'module_key' => 'inc']);
        // Permission::firstOrCreate(['name' => 'incident.store', 'guard_name' => 'web', 'description' => 'Crear Registros', 'module_key' => 'inc']);
        Permission::firstOrCreate(['name' => 'incident.update', 'guard_name' => 'web', 'description' => 'Actualizar Registros', 'module_key' => 'inc']);
        Permission::firstOrCreate(['name' => 'incident.delete', 'guard_name' => 'web', 'description' => 'Eliminar Registros', 'module_key' => 'inc']);
        Permission::firstOrCreate(['name' => 'incident.assign', 'guard_name' => 'web', 'description' => 'Asignar Registros', 'module_key' => 'inc']);
        Permission::firstOrCreate(['name' => 'incident.all', 'guard_name' => 'web', 'description' => 'Todos los Registros', 'module_key' => 'inc']);
        
                // NOTICIAS
        Permission::firstOrCreate([
            'name' => 'news.index',
            'guard_name' => 'web',
            'description' => 'Leer Registros',
            'module_key' => 'news'
        ]);
        Permission::firstOrCreate([
            'name' => 'news.store',
            'guard_name' => 'web',
            'description' => 'Crear Registros',
            'module_key' => 'news'
        ]);
        Permission::firstOrCreate([
            'name' => 'news.update',
            'guard_name' => 'web',
            'description' => 'Actualizar Registros',
            'module_key' => 'news'
        ]);
        Permission::firstOrCreate([
            'name' => 'news.delete',
            'guard_name' => 'web',
            'description' => 'Eliminar Registros',
            'module_key' => 'news'
        ]);

    }
}
