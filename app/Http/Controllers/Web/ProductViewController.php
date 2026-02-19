<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductViewController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('user:id,name,email,profile_photo_path');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%");
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->paginate(16);
        $recentUsers = User::select('id', 'name', 'email', 'profile_photo_path')
            ->latest()
            ->take(5)
            ->get();

        return view('products.index', compact('products', 'recentUsers'));
    }

    public function show($id)
    {
        $product = Product::with('user:id,name,email,profile_photo_path')->findOrFail($id);
        return view('products.info', compact('product'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
            'category'    => 'required|string|max:255',
        ]);

        $data['user_id'] = Auth::id() ?? 1;
        $data['sku'] = 'SKU-' . strtoupper(Str::random(8));
        $data['barcode'] = 'BC-' . rand(1000000000, 9999999999);

        // Almacenar imagen en storage local
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = 'products/' . time() . '_' . Str::slug($data['name']) . '.' . $image->getClientOriginalExtension();

            // Guardar imagen en storage público local
            $image->storeAs('', $fileName, 'public');

            // Guardar solo el PATH, no URL completa
            $data['image'] = $fileName;
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'      => 'required|string',
            'price'     => 'required|numeric',
            'stock'     => 'required|integer',
            'image'     => 'nullable|image|max:2048',
            'category'  => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $product = Product::findOrFail($id);
        $updateData = $request->only(['name', 'description', 'price', 'stock', 'category']);

        // Almacenar imagen en storage local
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = 'products/' . time() . '_' . Str::slug($updateData['name']) . '.' . $image->getClientOriginalExtension();

            // Guardar nueva imagen en storage público local
            $image->storeAs('', $fileName, 'public');

            // Eliminar imagen anterior si existe
            if ($product->image && str_starts_with($product->image, 'products/')) {
                Storage::disk('public')->delete($product->image);
            }

            $updateData['image'] = $fileName;
        }

        $product->update($updateData);

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Eliminar imagen del storage local si existe
        if ($product->image && str_starts_with($product->image, 'products/')) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado.');
    }
}
