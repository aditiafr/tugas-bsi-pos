@extends('backend.v_layouts.app')
@section('content')

<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">{{ $judul }}</h2>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    @if ($show->gambar)
                    <img src="{{ asset('storage/img-produk/' . $show->gambar) }}" class="w-full rounded-lg border-2 border-gray-300">
                    @else
                    <img src="{{ asset('storage/img-produk/img-default.jpg') }}" class="w-full rounded-lg border-2 border-gray-300">
                    @endif
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ID Produk</label>
                        <p class="text-gray-900">{{ $show->id_produk }}</p>
                    </div>
                    <!-- <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Barcode</label>
                        <p class="text-gray-900">{{ $show->barcode ?? '-' }}</p>
                    </div> -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                        <p class="text-gray-900">{{ $show->nama_produk }}</p>
                    </div>
                    <!-- <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Beli</label>
                            <p class="text-gray-900">Rp. {{ number_format($show->harga_beli, 0, ',', '.') }}</p>
                        </div>
                    </div> -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual</label>
                        <p class="text-gray-900">Rp. {{ number_format($show->harga_jual, 0, ',', '.') }}</p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                            <p class="text-gray-900">{{ $show->stock }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stock Min</label>
                            <p class="text-gray-900">{{ $show->stock_min }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                            <p class="text-gray-900">{{ $show->satuan ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3 border-t pt-4">
                <a href="{{ route('backend.produk.edit', $show->id_produk) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors shadow-md">
                    <i class="fas fa-edit mr-2"></i>Ubah
                </a>
                <a href="{{ route('backend.produk.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors shadow-md">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

@endsection