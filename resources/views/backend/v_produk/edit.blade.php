@extends('backend.v_layouts.app')
@section('content')

<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">{{ $judul }}</h2>
        </div>

        <form action="{{ route('backend.produk.update', $edit->id_produk) }}" method="post" enctype="multipart/form-data" class="p-6">
            @method('put')
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar</label>
                    <div class="mb-4">
                        @if ($edit->gambar)
                        <img src="{{ asset('storage/img-produk/' . $edit->gambar) }}" class="foto-preview w-full rounded-lg border-2 border-gray-300">
                        @else
                        <img src="{{ asset('storage/img-produk/img-default.jpg') }}" class="foto-preview w-full rounded-lg border-2 border-gray-300">
                        @endif
                    </div>
                    <input type="file" name="gambar" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('gambar') border-red-500 @enderror" onchange="previewFoto()">
                    @error('gambar')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">ID Produk</label>
                        <input type="text" name="id_produk" value="{{ old('id_produk', $edit->id_produk) }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('id_produk') border-red-500 @enderror" placeholder="Masukkan ID Produk">
                        @error('id_produk')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Barcode</label>
                        <input type="text" name="barcode" value="{{ old('barcode', $edit->barcode) }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('barcode') border-red-500 @enderror" placeholder="Masukkan Barcode">
                        @error('barcode')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                        <input type="text" name="nama_produk" value="{{ old('nama_produk', $edit->nama_produk) }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('nama_produk') border-red-500 @enderror" placeholder="Masukkan Nama Produk">
                        @error('nama_produk')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Beli</label>
                            <input type="text" onkeypress="return hanyaAngka(event)" name="harga_beli" value="{{ old('harga_beli', $edit->harga_beli) }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('harga_beli') border-red-500 @enderror" placeholder="Masukkan Harga Beli">
                            @error('harga_beli')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Jual</label>
                            <input type="text" onkeypress="return hanyaAngka(event)" name="harga_jual" value="{{ old('harga_jual', $edit->harga_jual) }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('harga_jual') border-red-500 @enderror" placeholder="Masukkan Harga Jual">
                            @error('harga_jual')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stock</label>
                            <input type="text" onkeypress="return hanyaAngka(event)" name="stock" value="{{ old('stock', $edit->stock) }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('stock') border-red-500 @enderror" placeholder="Masukkan Stock">
                            @error('stock')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stock Min</label>
                            <input type="text" onkeypress="return hanyaAngka(event)" name="stock_min" value="{{ old('stock_min', $edit->stock_min) }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('stock_min') border-red-500 @enderror" placeholder="Masukkan Stock Min">
                            @error('stock_min')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Satuan</label>
                            <input type="text" name="satuan" value="{{ old('satuan', $edit->satuan) }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('satuan') border-red-500 @enderror" placeholder="Masukkan Satuan">
                            @error('satuan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3 border-t pt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors shadow-md">
                    <i class="fas fa-save mr-2"></i>Perbaharui
                </button>
                <a href="{{ route('backend.produk.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors shadow-md">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
