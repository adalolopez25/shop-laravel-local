<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $operator = config('database.default') === 'pgsql' ? 'ILIKE' : 'LIKE';

            $query->where(function($q) use ($search, $operator) {
                $q->where('name', $operator, "%{$search}%")
                  ->orWhere('description', $operator, "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->get('category'));
        }

        $products = $query->latest()->paginate(16);

        return response()->json($products);
    }

    public function store(Request $request)
    {
        Log::info('Creando nuevo producto');

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|max:5120',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'description', 'price', 'stock', 'category']);
        $data['user_id'] = Auth::id() ?? 1;
        $data['sku'] = 'SKU-' . strtoupper(Str::random(8));
        $data['barcode'] = 'BC-' . rand(1000000000, 9999999999);

        if ($request->hasFile('image')) {
            try {
                $image = $request->file('image');
                $fileName = 'products/' . time() . '_' . Str::slug($data['name']) . '.' . $image->getClientOriginalExtension();

                $image->storeAs('', $fileName, 'public');

                $data['image'] = $fileName;

                Log::info('Imagen guardada', ['disk' => 'public', 'path' => $fileName]);
            } catch (\Exception $e) {
                Log::error('Fallo al subir imagen', ['error' => $e->getMessage()]);
                $data['image'] = null;
            }
        }

        $product = Product::create($data);

        return response()->json(['message' => 'Producto creado', 'product' => $product], 201);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:5120',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'price', 'stock', 'description', 'category']);

        if ($request->hasFile('image')) {
            try {
                $image = $request->file('image');
                $fileName = 'products/' . time() . '_' . Str::slug($data['name']) . '.' . $image->getClientOriginalExtension();

                $image->storeAs('', $fileName, 'public');

                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }

                $data['image'] = $fileName;
            } catch (\Exception $e) {
                Log::error('Error actualizando imagen', ['error' => $e->getMessage()]);
            }
        }

        $product->update($data);

        return response()->json(['message' => 'Producto actualizado', 'product' => $product]);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Producto eliminado']);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }
}