@extends('admin.layouts.app')

@section('title','Edit Produk')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-700">
            <ul class="list-disc pl-6">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-medium">Nama Produk</label>
            <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Harga</label>
            <input type="number" name="price" class="w-full border rounded p-2" value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Stok</label>
            <input type="number" name="stock" class="w-full border rounded p-2" value="{{ old('stock', $product->stock) }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Producer</label>
            <input type="text" name="producer" class="w-full border rounded p-2" value="{{ old('producer', $product->producer) }}">
        </div>

        <div class="mb-4">
            <label class="block font-medium">Deskripsi</label>
            <textarea name="description" class="w-full border rounded p-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Gambar Produk</label>
            <input type="file" name="image" class="w-full border p-2">
            @if($product->image)
                <p class="mt-2 text-sm text-gray-500">Gambar saat ini:</p>
                <img src="{{ asset('images/'.$product->image) }}" alt="{{ $product->name }}" class="w-32 mt-2 rounded shadow">
            @endif
        </div>

            {{-- <div class="mb-3">
                <label for="image" class="form-label">Foto Produk</label>
                <input type="file" name="image" id="image" 
                    class="form-control @error('image') is-invalid @enderror"
                    accept="image/*">
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div> --}}
        

        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded bg-gray-300">Batal</a>
            <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
