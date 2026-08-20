<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Crée (ou met à jour) un compte administrateur par défaut.
     *
     * Ce seeder est indépendant de DatabaseSeeder : il ne modifie rien
     * d'existant et peut être lancé isolément :
     *
     *   php artisan db:seed --class=AdminSeeder
     *
     * Identifiants par défaut (à changer après la première connexion) :
     *   email    : admin@footballconnect.local
     *   password : Admin1234!
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@footballconnect.local'],
            [
                'name'         => 'Administrateur',
                'password'     => Hash::make('Admin1234!'),
                'role'         => 'admin',
                'is_verified'  => true,
                'is_suspended' => false,
                'is_banned'    => false,
            ]
        );

        $this->command?->info('Compte admin prêt : admin@footballconnect.local / Admin1234!');
    }
}