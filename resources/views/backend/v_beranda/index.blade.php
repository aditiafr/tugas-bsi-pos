@extends('backend.v_layouts.app')
@section('content')
<!-- contentAwal -->

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-2xl mb-0 text-gray-800 font-bold">{{ $judul }}</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-lg shadow-md overflow-hidden">
            <div class="p-6 text-white relative">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-6xl font-bold mb-0">{{ $totalUsers }}</h1>
                        <p class="mt-2 text-lg">User</p>
                    </div>
                    <i class="fas fa-user-friends text-5xl opacity-50"></i>
                </div>
                <div class="mt-4">
                    <a href="#" class="text-white no-underline flex items-center">
                        <span class="text-sm">More info</span>
                        <i class="fas fa-arrow-circle-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-red-700 rounded-lg shadow-md overflow-hidden">
            <div class="p-6 text-white relative">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-6xl font-bold mb-0">{{ $totalProduk }}</h1>
                        <p class="mt-2 text-lg">Produk</p>
                    </div>
                    <i class="fas fa-shopping-cart text-5xl opacity-50"></i>
                </div>
                <div class="mt-4">
                    <a href="{{ route('backend.produk.index') }}" class="text-white no-underline flex items-center">
                        <span class="text-sm">More info</span>
                        <i class="fas fa-arrow-circle-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="h-1 bg-red-500"></div>
            <div class="p-4">
                <div class="flex justify-between items-center mb-4">
                    <h6 class="text-sm font-semibold text-blue-400">Info Stock Produk yang Kurang</h6>
                    <i class="fas fa-arrow-circle-right text-blue-400"></i>
                </div>
                <div class="space-y-2">
                    @forelse($stockKurang as $item)
                    <div class="flex justify-between items-center border-b border-gray-200 pb-2 last:border-0 last:pb-0">
                        <span class="text-sm text-gray-600">{{ $item->nama_produk }}</span>
                        <span class="text-xs text-red-600 font-medium">Stock : {{ $item->stock }}</span>
                    </div>
                    @empty
                    <div class="text-sm text-gray-600 text-center py-2">Tidak ada stock yang kurang</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="h-1 bg-green-500"></div>
            <div class="p-4">
                <div class="mb-4">
                    <h6 class="text-sm font-semibold text-blue-400">Omset Harin Ini</h6>
                </div>
                <div class="flex items-center justify-center">
                    <h2 class="text-3xl font-bold text-blue-600">Rp. {{ number_format($omsetHariIni, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="h-1 bg-yellow-500"></div>
            <div class="p-4">
                <div class="mb-4">
                    <h6 class="text-sm font-semibold text-blue-400">Omset Bulan Ini</h6>
                </div>
                <div class="flex items-center justify-center">
                    <h2 class="text-3xl font-bold text-blue-600">Rp. {{ number_format($omsetBulanIni, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- contentAkhir -->
@endsection