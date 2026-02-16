<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Roles

        $adminRole = Role::create(['name' => 'admin']);
        $editorRole = Role::create(['name' => 'editor']);

        // Permisos

        // -- Prmiso para categorias
        $permissionIndexCategory = Permission::create(['name' => 'view categories']);
        $permissionCreateCategory = Permission::create(['name' => 'create categories']);
        $permissionEditCategory = Permission::create(['name' => 'edit categories']);
        $permissionDeleteCategory = Permission::create(['name' => 'delete categories']);

        // -- Prmiso para services
        $permissionIndexPosts= Permission::create(['name' => 'view posts']);
        $permissionCreatePosts = Permission::create(['name' => 'create posts']);
        $permissionEditPosts = Permission::create(['name' => 'edit posts']);
        $permissionDeletePosts = Permission::create(['name' => 'delete posts']);

        // -- Prmiso para posts
        $permissionIndexService= Permission::create(['name' => 'view services']);
        $permissionCreateService = Permission::create(['name' => 'create services']);
        $permissionEditService = Permission::create(['name' => 'edit services']);
        $permissionDeleteService = Permission::create(['name' => 'delete services']);
        $permissionPublisService = Permission::create(['name' => 'publish services']);

        // -- Prmiso para usuarios
        $permissionIndexUser= Permission::create(['name' => 'view users']);
        $permissionCreateUser = Permission::create(['name' => 'create users']);
        $permissionEditUser = Permission::create(['name' => 'edit users']);
        $permissionDeleteUser = Permission::create(['name' => 'delete users']);
        $permissionAssignRoles = Permission::create(['name' => 'assign roles']);
        $permissionAssignPermissions = Permission::create(['name' => 'assign permissions']);

        // Asignar permisos a roles
        // Rol Admin: Todos los Permisos
        $adminRole->givePermissionTo(Permission::all());

        // Asignar permisos a roles
        // Rol Editor: Permisos especificos
        $editorRole->givePermissionTo([
            $permissionIndexCategory,
            $permissionEditCategory,
            $permissionIndexService,
            $permissionEditService,
        ]);




    }
}
