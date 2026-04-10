<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'Create User', 'key' => 'create_user'],
            ['name' => 'Edit User', 'key' => 'edit_user'],
            ['name' => 'Delete User', 'key' => 'delete_user'],
            ['name' => 'View User', 'key' => 'view_user'],
        ];

        foreach ($permissions as $perm) {

            Permission::updateOrCreate(
                ['key' => $perm['key']], 
                [
                    'name' => $perm['name'],
                    'key'  => $perm['key']
                ]
            );
        }
    }
}
