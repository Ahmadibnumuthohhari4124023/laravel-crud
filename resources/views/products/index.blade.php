@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Daftar Produk</h1>
            <p class="text-sm text-gray-500 mt-0.5">Total: {{ $products->total() }} produk</p>
        </div>
        <a href="{{ route('products.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
            + Tambah
        </a>
    </div>

    @if($products->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Nama Produk</th>
                        <th class="px-6 py-3 text-left">Deskripsi</th>
                        <th class="px-6 py-3 text-right">Harga</th>
                        <th class="px-6 py-3 text-center">Stok</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $product->name }}</td>
                        <td class="px-6 py-4 text-gray-500 max-w-xs truncate">
                            {{ $product->description ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-right font-semibold text-blue-600">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $product->stock > 10 ? 'bg-green-100 text-green-700' : ($product->stock > 0 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('products.show', $product) }}"
                                   class="text-gray-500 hover:text-gray-700 px-2 py-1 rounded hover:bg-gray-100 transition text-xs">
                                    Detail
                                </a>
                                <a href="{{ route('products.edit', $product) }}"
                                   class="text-blue-600 hover:text-blue-800 px-2 py-1 rounded hover:bg-blue-50 transition text-xs">
                                    Edit
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 px-2 py-1 rounded hover:bg-red-50 transition text-xs">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $products->links() }}
        </div>

    @else
        <div class="text-center py-16 text-gray-400">
            <p class="text-5xl mb-4">📦</p>
            <p class="text-lg font-medium text-gray-500">Belum ada produk</p>
            <p class="text-sm mt-1">Klik tombol "+ Tambah" untuk menambahkan produk pertama.</p>
            <a href="{{ route('products.create') }}"
               class="inline-block mt-4 bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                + Tambah Produk
            </a>
        </div>
    @endif

</div>
@endsection
