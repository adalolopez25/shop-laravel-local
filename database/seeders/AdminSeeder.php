<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function createTeam(User $user)
    {
        if (class_exists(Team::class) && $user->ownedTeams()->count() === 0) {
            $user->ownedTeams()->save(Team::forceCreate([
                'user_id' => $user->id,
                'name' => explode(' ', $user->name, 2)[0]."'s Team",
                'personal_team' => true,
            ]));
        }
    }

    public function run(): void
    {
        // updateOrCreate: Si existe, actualiza los datos. Si no, lo crea.
        $admin = User::updateOrCreate(
            ['email' => 'andresadalo25@gmail.com'], 
            [
                'name' => 'Andres Master',
                'password' => Hash::make('admin12345'), // Ahora sí se actualizará
                'role' => 'admin',
            ]
        );

        $this->createTeam($admin);
    }
}