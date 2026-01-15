@extends('backend.v_layouts.app')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-2xl mb-0 text-gray-800 font-bold">{{ $judul }}</h2>
        <nav class="text-sm">
            <ol class="list-none p-0 inline-flex">
                <li class="flex items-center">
                    <a href="{{ route('backend.beranda') }}" class="text-gray-600 hover:text-gray-900">Home</a>
                    <i class="fas fa-chevron-right mx-2 text-gray-400"></i>
                </li>
                <li class="text-gray-500">Transaksi Penjualan</li>
            </ol>
        </nav>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Tambah Produk</h3>
                <form method="POST" action="{{ route('backend.penjualan.add-to-cart') }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Produk</label>
                            <select name="id_produk" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">-- Pilih Produk --</option>
                                @foreach($produk as $p)
                                <option value="{{ $p->id_produk }}" data-stock="{{ $p->stock }}">{{ $p->nama_produk }} - Rp. {{ number_format($p->harga_jual, 0, ',', '.') }} (Stock: {{ $p->stock }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Qty</label>
                            <input type="number" name="qty" min="1" value="1" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <button type="submit" class="mt-4 bg-teal-500 hover:bg-teal-600 text-white px-6 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Tambah Produk</span>
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Daftar Produk</h3>
                @if(count($cart) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Harga</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($cart as $index => $item)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $item['nama_produk'] }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($item['harga_jual'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $item['qty'] }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($item['jml_harga'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                    <a href="{{ route('backend.penjualan.remove-from-cart', $index) }}" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-8 text-gray-500">
                    Belum ada produk ditambahkan
                </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pembayaran</h3>
                <form method="POST" action="{{ route('backend.penjualan.store') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No Nota</label>
                            <input type="text" name="no_jual" value="{{ $noNota }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Nota</label>
                            <input type="date" name="tgl_jual" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukan keterangan (opsional)"></textarea>
                        </div>
                        <div class="border-t border-gray-200 pt-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-4">Rincian Pembayaran</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Bayar</label>
                                    <input type="text" id="total-bayar-display" value="Rp. {{ number_format($grandTotal, 0, ',', '.') }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                                    <input type="hidden" id="total-bayar" value="{{ $grandTotal }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Pembayaran</label>
                                    <input type="number" id="pembayaran-input" name="jml_bayar" min="0" value="{{ $grandTotal }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div class="flex items-end gap-2">
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Kembalian</label>
                                        <input type="text" id="kembalian-display" value="Rp. 0" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                                    </div>
                                    <button type="button" id="btn-hitung-kembalian" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors">
                                        <i class="fas fa-calculator"></i> Hitung
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg flex items-center justify-center space-x-2 transition-colors">
                            <i class="fas fa-save"></i>
                            <span>Simpan Transaksi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm border-t-4 border-red-500 p-8 sticky top-6">
                <div class="text-center">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Grand Total</h3>
                    <div class="text-4xl font-bold text-red-600">Rp. {{ number_format($grandTotal, 0, ',', '.') }}</div>
                    @if(count($cart) > 0)
                    <a href="{{ route('backend.penjualan.clear-cart') }}" class="mt-4 inline-block bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm" onclick="return confirm('Yakin ingin mengosongkan cart?')">
                        <i class="fas fa-trash"></i> Kosongkan Cart
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function formatRupiah(angka) {
        return 'Rp. ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    document.getElementById('btn-hitung-kembalian').addEventListener('click', function() {
        const totalBayar = parseFloat(document.getElementById('total-bayar').value) || 0;
        const pembayaran = parseFloat(document.getElementById('pembayaran-input').value) || 0;
        const kembalian = pembayaran - totalBayar;

        document.getElementById('kembalian-display').value = formatRupiah(kembalian);
    });

    document.getElementById('pembayaran-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('btn-hitung-kembalian').click();
        }
    });
</script>

@endsection