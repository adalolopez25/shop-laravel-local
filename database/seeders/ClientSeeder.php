<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function createTeam(User $user)
    {
        // Solo creamos el equipo si el usuario no tiene uno ya asignado
        if (class_exists(Team::class) && $user->ownedTeams()->count() === 0) {
            $user->ownedTeams()->save(Team::forceCreate([
                'user_id' => $user->id,
                'name' => explode(' ', $user->name, 2)[0] . "'s Team",
                'personal_team' => true,
            ]));
        }
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // firstOrCreate busca por email. Si existe, lo devuelve; si no, lo crea.
        $Client = User::firstOrCreate(
            ['email' => 'client@test.com'],
            [
                'name' => 'User Client',
                'password' => Hash::make('client12345'),
                'role' => 'client',
            ]
        );

        $this->createTeam($Client);
    }
}
