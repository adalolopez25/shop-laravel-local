<?php
namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function upload(UploadedFile $file, string $folder = 'products')
    {
        // En producción (Render), usar S3/Cloudinary
        if (app()->environment('production')) {
            // Para S3
            // $path = $file->store($folder, 's3');
            // return Storage::disk('s3')->url($path);

            // Para Cloudinary
            // $result = Cloudinary::upload($file->getRealPath());
            // return $result->getSecurePath();

            // Temporal: placeholder hasta que configures S3/Cloudinary
            return 'https://via.placeholder.com/400x300/1e293b/64748b?text=Temporal';
        }

        // En local, usar storage público
        $path = $file->store($folder, 'public');
        return Storage::url($path);
    }

    public function delete(string $path)
    {
        if (app()->environment('production')) {
            // Eliminar de S3/Cloudinary
            // Storage::disk('s3')->delete($path);
            return true;
        }

        // Eliminar de storage local
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }
}
