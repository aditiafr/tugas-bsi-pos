@extends('backend.v_layouts.app')
@section('content')
<!-- template -->

<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h2 class="text-2xl font-bold text-white">{{ $judul }}</h2>
        </div>

        <form class="form-horizontal" action="{{ route('backend.laporan.cetakproduk') }}" method="post" target="_blank" class="p-6">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Awal</label>
                    <input type="date" name="tanggal_awal" value="{{ old('tanggal_awal') }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tanggal_awal') border-red-500 @enderror">
                    @error('tanggal_awal')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" value="{{ old('tanggal_akhir') }}" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tanggal_akhir') border-red-500 @enderror">
                    @error('tanggal_akhir')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors shadow-md">
                    <i class="fas fa-print mr-2"></i>Cetak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- end template-->
@endsection
