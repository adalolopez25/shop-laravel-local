<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ThumbnailService
{
    /**
     * Generar thumbnail de una imagen local
     * Retorna la ruta del thumbnail relativo a storage/app/public
     */
    public static function generate(UploadedFile $file, string $folder = 'products', int $width = 300, int $height = 300): ?string
    {
        try {
            // Obtener imagen original
            $source = imagecreatefromstring($file->getContent());
            if (!$source) {
                return null;
            }

            // Calculo de proporción
            $sourceWidth = imagesx($source);
            $sourceHeight = imagesy($source);
            $ratio = min($width / $sourceWidth, $height / $sourceHeight);

            $newWidth = (int)($sourceWidth * $ratio);
            $newHeight = (int)($sourceHeight * $ratio);

            // Crear thumbnail
            $thumb = imagecreatetruecolor($width, $height);

            // Fondo blanco
            $white = imagecolorallocate($thumb, 255, 255, 255);
            imagefill($thumb, 0, 0, $white);

            // Copiar imagen redimensionada
            imagecopyresampled(
                $thumb, $source,
                (int)(($width - $newWidth) / 2),
                (int)(($height - $newHeight) / 2),
                0, 0,
                $newWidth, $newHeight,
                $sourceWidth, $sourceHeight
            );

            // Guardar thumbnail
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $path = $folder . '/thumbnails/' . $fileName;

            ob_start();
            imagejpeg($thumb, null, 85);
            $content = ob_get_clean();

            Storage::disk('public')->put($path, $content);

            imagedestroy($thumb);
            imagedestroy($source);

            return $path;
        } catch (\Exception $e) {
            \Log::error('Error generando thumbnail', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Obtener URL del thumbnail
     */
    public static function getUrl(?string $thumbnailPath): ?string
    {
        if (!$thumbnailPath || !Storage::disk('public')->exists($thumbnailPath)) {
            return null;
        }

        return Storage::url($thumbnailPath);
    }
}
