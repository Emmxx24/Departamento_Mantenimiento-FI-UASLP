<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['clave' => 'Superadmin'],
            [
                'nombre'   => 'Superadmin',
                'ap_pat'   => '1',
                'email'    => 'ingenieriamantenimientouaslp@gmail.com',
                'password' => Hash::make('M9wLb1f61uVe'),
                'rol'      => 'Superadministrador',
                'activo'   => 1,
            ]
        );

        User::firstOrCreate(
            ['clave' => 'SuperadminRes'],
            [
                'nombre'   => 'SuperadminRes',
                'ap_pat'   => '2',
                'email'    => 'uaslpmantenimientofi@gmail.com',
                'password' => Hash::make('532JoI2mejvQ'),
                'rol'      => 'Superadministrador',
                'activo'   => 1,
            ]
        );
    }
}
