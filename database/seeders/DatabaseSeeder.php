<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rolePermissions = [
            'admin' => [],
            'reviewer' => ['ViewAny:HomeScreen', 'View:HomeScreen'],
            'cordinateur' => [
                'ViewAny:HomeScreen',
                'View:HomeScreen',
                'Create:HomeScreen',
                'Update:HomeScreen',
                'Delete:HomeScreen',
            ],
            'author' => [
                'ViewAny:HomeScreen',
                'View:HomeScreen',
                'Create:HomeScreen',
                'Update:HomeScreen',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, 'web');

            $role->syncPermissions(
                collect($permissions)
                    ->map(fn (string $permission): Permission => Permission::findOrCreate($permission, 'web'))
                    ->all(),
            );
        }

        foreach ([
            ['name' => 'Genesis Admin', 'email' => 'admin@gensis.org', 'role' => 'admin'],
            ['name' => 'Genesis Reviewer', 'email' => 'reviewer@gensis.org', 'role' => 'reviewer'],
            ['name' => 'Genesis Author', 'email' => 'author@gensis.org', 'role' => 'author'],
            ['name' => 'Genesis Cordinateur', 'email' => 'cordinateur@gensis.org', 'role' => 'cordinateur'],
        ] as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
            );

            $user->syncRoles([$account['role']]);
        }
    }
}
