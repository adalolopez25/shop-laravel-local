<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasProfilePhoto, HasTeams, Notifiable, TwoFactorAuthenticatable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token', 'two_factor_recovery_codes', 'two_factor_secret'];

    protected $appends = ['profile_photo_url'];

    private ?string $cachedProfilePhotoUrl = null;

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Actualizar foto de perfil - LOCAL STORAGE
     */
    public function updateProfilePhoto(UploadedFile $photo)
    {
        if ($this->profile_photo_path) {
            $this->deleteProfilePhoto();
        }

        $fileName = 'profiles/' . $this->id . '_' . time() . '.' . $photo->getClientOriginalExtension();

        $photo->storeAs('profiles', basename($fileName), [
            'disk' => 'public',
            'visibility' => 'public'
        ]);

        $this->forceFill(['profile_photo_path' => $fileName])->save();

        return $this;
    }

    /**
     * Eliminar foto de perfil
     */
    public function deleteProfilePhoto()
    {
        if (!$this->profile_photo_path) {
            return;
        }

        try {
            Storage::disk('public')->delete($this->profile_photo_path);
        } catch (\Exception $e) {
            Log::warning('No se pudo eliminar la foto', ['error' => $e->getMessage()]);
        }

        $this->forceFill(['profile_photo_path' => null])->save();
    }

    /**
     * Obtener URL de la foto de perfil - CORRECCIÓN PARA DOCKER LOCAL (CON CACHE)
     */
    public function getProfilePhotoUrlAttribute()
    {
        // Retornar URL cacheada en memoria si existe
        if ($this->cachedProfilePhotoUrl !== null) {
            return $this->cachedProfilePhotoUrl;
        }

        if (!$this->profile_photo_path) {
            return $this->cachedProfilePhotoUrl = $this->defaultProfilePhotoUrl();
        }

        // Usar thumbnail si está disponible (mejor rendimiento para listas)
        if ($this->profile_photo_thumbnail) {
            $thumbnailUrl = Storage::url($this->profile_photo_thumbnail);
            if ($thumbnailUrl) {
                return $this->cachedProfilePhotoUrl = $thumbnailUrl;
            }
        }

        // Para desarrollo local: usar URL del storage público
        return $this->cachedProfilePhotoUrl = asset('storage/' . ltrim($this->profile_photo_path, '/'));
    }
}