<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================
        // PERMISOS DE USUARIOS (existentes)
        // =====================================================
        Permission::firstOrCreate(['name' => 'create user']);
        Permission::firstOrCreate(['name' => 'view user']);
        Permission::firstOrCreate(['name' => 'edit user']);
        Permission::firstOrCreate(['name' => 'delete user']);

        // =====================================================
        // PREINSCRIPCIÓN
        // =====================================================
        Permission::firstOrCreate(['name' => 'ver_preinscrito']);
        Permission::firstOrCreate(['name' => 'crear_preinscrito']);
        Permission::firstOrCreate(['name' => 'editar_preinscrito']);
        Permission::firstOrCreate(['name' => 'eliminar_preinscrito']);
        Permission::firstOrCreate(['name' => 'subir_documentos']);

        // =====================================================
        // PENDIENTES
        // =====================================================
        Permission::firstOrCreate(['name' => 'ver_pendiente']);
        Permission::firstOrCreate(['name' => 'editar_pendiente']);
        Permission::firstOrCreate(['name' => 'eliminar_pendiente']);
        Permission::firstOrCreate(['name' => 'revisar_pendiente']);
        Permission::firstOrCreate(['name' => 'habilitar_portal']);
        Permission::firstOrCreate(['name' => 'limpiar_firma']);

        // =====================================================
        // CLIENTES
        // =====================================================
        Permission::firstOrCreate(['name' => 'ver_cliente']);
        Permission::firstOrCreate(['name' => 'editar_cliente']);
        Permission::firstOrCreate(['name' => 'eliminar_cliente']);

        // =====================================================
        // DESCARTADOS
        // =====================================================
        Permission::firstOrCreate(['name' => 'ver_descartado']);
        Permission::firstOrCreate(['name' => 'eliminar_descartado']);

        // =====================================================
        // REPORTES Y DASHBOARD
        // =====================================================
        Permission::firstOrCreate(['name' => 'ver_reportes']);
        Permission::firstOrCreate(['name' => 'ver_dashboard']);

        // =====================================================
        // ROLES
        // =====================================================
        $adminRole    = Role::firstOrCreate(['name' => 'Administrador']);
        $editorRole   = Role::firstOrCreate(['name' => 'Editor']);
        $cajeraRole   = Role::firstOrCreate(['name' => 'Cajera']);
        $tecnicoRole  = Role::firstOrCreate(['name' => 'Técnico']);
        $clienteRole  = Role::firstOrCreate(['name' => 'Cliente']);

        // =====================================================
        // ADMINISTRADOR — todo
        // =====================================================
        $adminRole->givePermissionTo([
            'create user', 'view user', 'edit user', 'delete user',
            'ver_preinscrito', 'crear_preinscrito', 'editar_preinscrito', 'eliminar_preinscrito', 'subir_documentos',
            'ver_pendiente', 'editar_pendiente', 'eliminar_pendiente', 'revisar_pendiente', 'habilitar_portal', 'limpiar_firma',
            'ver_cliente', 'editar_cliente', 'eliminar_cliente',
            'ver_descartado', 'eliminar_descartado',
            'ver_reportes', 'ver_dashboard',
        ]);

        // =====================================================
        // EDITOR — todo menos eliminar
        // =====================================================
        $editorRole->givePermissionTo([
            'view user', 'edit user',
            'ver_preinscrito', 'crear_preinscrito', 'editar_preinscrito', 'subir_documentos',
            'ver_pendiente', 'editar_pendiente', 'revisar_pendiente', 'habilitar_portal', 'limpiar_firma',
            'ver_cliente', 'editar_cliente',
            'ver_descartado',
            'ver_reportes', 'ver_dashboard',
        ]);

        // =====================================================
        // CAJERA — ver y crear, solo subir documentos
        // =====================================================
        $cajeraRole->givePermissionTo([
            'create user', 'view user',
            'ver_preinscrito', 'crear_preinscrito', 'subir_documentos',
            'ver_pendiente',
            'ver_cliente',
            'ver_dashboard',
        ]);

        // =====================================================
        // TÉCNICO — ver pendientes y revisarlos
        // =====================================================
        $tecnicoRole->givePermissionTo([
            'view user',
            'ver_pendiente', 'revisar_pendiente',
            'ver_cliente',
            'ver_dashboard',
        ]);

        // CLIENTE — sin permisos del panel
        // $clienteRole — no se asignan permisos
    }
}