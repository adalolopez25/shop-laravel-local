<?php

namespace App\Actions\Jetstream;

use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Jetstream\Contracts\DeletesTeams;
use Laravel\Jetstream\Contracts\DeletesUsers;

class DeleteUser implements DeletesUsers
{
    /**
     * Create a new action instance.
     */
    public function __construct(protected DeletesTeams $deletesTeams)
    {
    }

    /**
     * Delete the given user and all their related data including profile photo and products
     */
    public function delete(User $user): void
    {
        DB::transaction(function () use ($user) {
            // Eliminar foto de perfil de Cloudinary
            $user->deleteProfilePhoto();

            // Eliminar todas las imágenes de productos del usuario (batch delete)
            $cloudinaryIds = $user->products()
                ->whereNotNull('cloudinary_public_id')
                ->pluck('cloudinary_public_id')
                ->toArray();

            if (!empty($cloudinaryIds)) {
                $cloudinary = new \App\Services\CloudinaryService();
                foreach ($cloudinaryIds as $id) {
                    $cloudinary->delete($id);
                }
            }

            // Eliminar todos los productos del usuario
            $user->products()->forceDelete();

            // Eliminar equipos
            $this->deleteTeams($user);

            // Eliminar tokens (batch delete)
            $user->tokens()->delete();
            $user->delete();
        });
    }

    /**
     * Delete the teams and team associations attached to the user.
     */
    protected function deleteTeams(User $user): void
    {
        $user->teams()->detach();

        $user->ownedTeams->each(function (Team $team) {
            $this->deletesTeams->delete($team);
        });
    }
}
