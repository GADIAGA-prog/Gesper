<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Pour éviter les soucis de cache permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions (minimum utile)
        $perms = [
            'users.manage',
            'users.read',
            'parametrage.access',
            'effectifs.access',
            'budget.access',
            'stats.access',
        ];

        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        // Rôles
        $admin = Role::firstOrCreate(['name' => 'ADMIN']);
        $param = Role::firstOrCreate(['name' => 'PARAMETRAGE']);
        $eff   = Role::firstOrCreate(['name' => 'EFFECTIFS']);
        $bud   = Role::firstOrCreate(['name' => 'BUDGET']);
        $read  = Role::firstOrCreate(['name' => 'LECTURE']);

        // Affectations permissions
        $admin->syncPermissions($perms);

        $param->syncPermissions(['parametrage.access']);
        $eff->syncPermissions(['effectifs.access', 'stats.access']);
        $bud->syncPermissions(['budget.access', 'stats.access']);
        $read->syncPermissions(['stats.access', 'users.read']); // lecture uniquement

        // Crée l'admin initial si absent
        $email = 'admin@gesper.local';

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('admin1234'),
            ]
        );

        if (!$user->hasRole('ADMIN')) {
            $user->assignRole('ADMIN');
        }
    }
}
