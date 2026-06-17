@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline text-sm">
            ← Kembali ke Daftar Produk
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Detail Produk</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $product->name }}</h2>
                <p class="text-xs text-gray-400 mt-0.5">Ditambahkan: {{ $product->created_at->format('d M Y, H:i') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-medium
                {{ $product->stock > 10 ? 'bg-green-100 text-green-700' : ($product->stock > 0 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                Stok: {{ $product->stock }}
            </span>
        </div>

        <div class="px-6 py-5 space-y-4">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-1">Deskripsi</p>
                <p class="text-gray-700 text-sm leading-relaxed">
                    {{ $product->description ?? 'Tidak ada deskripsi.' }}
                </p>
            </div>

            <div class="border-t border-gray-100 pt-4">
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-1">Harga</p>
                <p class="text-2xl font-bold text-blue-600">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center gap-3">
            <a href="{{ route('products.edit', $product) }}"
               class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                Edit Produk
            </a>
            <form action="{{ route('products.destroy', $product) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-50 text-red-600 border border-red-200 px-5 py-2 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                    Hapus
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
