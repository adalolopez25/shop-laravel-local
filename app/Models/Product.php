<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'stock', 'category', 'image', 'image_thumbnail', 'user_id', 'sku', 'barcode'];

    protected $appends = ['full_image_url'];

    private ?string $cachedFullImageUrl = null;

    /**
     * Obtener URL completa de la imagen - VERSIÓN CORREGIDA (CON CACHE)
     */
    public function getFullImageUrlAttribute()
    {
        // Retornar URL cacheada en memoria si existe
        if ($this->cachedFullImageUrl !== null) {
            return $this->cachedFullImageUrl;
        }

        if (!$this->image) {
            return $this->cachedFullImageUrl = 'https://via.placeholder.com/400x300/1e293b/64748b?text=Sin+Imagen';
        }

        // Usar thumbnail si está disponible (mejor rendimiento)
        if ($this->image_thumbnail) {
            $thumbnailUrl = Storage::disk('public')->url($this->image_thumbnail);
            if ($thumbnailUrl) {
                return $this->cachedFullImageUrl = $thumbnailUrl;
            }
        }

        // Si es una URL completa (formato antiguo), retornarla
        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->cachedFullImageUrl = $this->image;
        }

        // Para desarrollo local - obtener URL del storage público
        if (Storage::disk('public')->exists($this->image)) {
            return $this->cachedFullImageUrl = Storage::url($this->image);
        }

        return $this->cachedFullImageUrl = 'https://via.placeholder.com/400x300/1e293b/64748b?text=' . urlencode($this->name);
    }

    /**
     * Eliminar imagen del storage cuando se elimine el producto
     */
    protected static function booted()
    {
        static::deleting(function ($product) {
            if ($product->image && str_starts_with($product->image, 'products/')) {
                Storage::disk('public')->delete($product->image);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
