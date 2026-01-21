<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{

    private $permissions = [

        'dashboard' => [
            'view'
        ],

        'user' => [
            'view', 
            'create',
            'edit',
            'delete',
        ],

        'resident' => [
            'view',
            'create',
            'edit',
            'delete',
        ],
        'report' => [
            'view',
            'create',
            'edit',
            'delete',
            'export',
        ],
        'report-category' => [
            'view',
            'create',
            'edit',
            'delete',
        ],
        'report-status' => [
            'view',
            'create',
            'edit',
            'delete',
        ],
    ];
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->permissions as $key => $value) {
            foreach ($value as $permission) {
                \Spatie\Permission\Models\Permission::firstOrCreate([
                    'name' => $key . '-' . $permission,
                    'guard_name' => 'web',
                ]);
            }
        }
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web'])
            ->givePermissionTo(\Spatie\Permission\Models\Permission::all());
        Role::firstOrCreate(['name' => 'resident', 'guard_name' => 'web'])
            ->givePermissionTo([
                'report-category-view',
                'report-view',
                'report-create',
                'report-edit',
                'report-delete',
                'report-export',
                'report-status-view',
            ]);
            
    }
}
