<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Intervention\Image\Facades\Image;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric',
        'stock'       => 'required|integer',
        'producer'    => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        // simpan ke storage/app/public/images
        $imagePath = $request->file('image')->store('images', 'public');
    }

    Product::create([
        'name'        => $request->name,
        'price'       => $request->price,
        'stock'       => $request->stock,
        'producer'    => $request->producer,
        'description' => $request->description,
        'image'       => $imagePath,
    ]);

    return redirect()->route('admin.products.index')->with('success','Produk berhasil ditambahkan');
}

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

public function update(Request $request, Product $product)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric',
        'stock'       => 'required|integer',
        'producer'    => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $imagePath = $product->image;

    if ($request->hasFile('image')) {
        // hapus file lama kalau ada
        if ($product->image && file_exists(storage_path('app/public/'.$product->image))) {
            unlink(storage_path('app/public/'.$product->image));
        }
        // simpan file baru
        $imagePath = $request->file('image')->store('images', 'public');
    }

    $product->update([
        'name'        => $request->name,
        'price'       => $request->price,
        'stock'       => $request->stock,
        'producer'    => $request->producer,
        'description' => $request->description,
        'image'       => $imagePath,
    ]);

    return redirect()->route('admin.products.index')->with('success','Produk berhasil diupdate');
}
    

    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path('images/'.$product->image))) {
            unlink(public_path('images/'.$product->image));
        }

        $product->delete();
        return redirect()->route('admin.products.index')->with('success','Produk berhasil dihapus');
    }

    // untuk halaman katalog (frontend)
    public function katalog()
    {
        $products = Product::all();
        return view('katalog', compact('products'));
    }
}
