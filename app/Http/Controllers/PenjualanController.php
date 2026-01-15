<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\JualHead;
use App\Models\JualDetail;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $lastJual = JualHead::orderBy('no_jual', 'desc')->first();
        $noNota = 'PJ' . str_pad($lastJual ? (int)substr($lastJual->no_jual, 2) + 1 : 1, 4, '0', STR_PAD_LEFT);


        $produk = Produk::orderBy('nama_produk', 'asc')->get();
        $cart = session()->get('penjualan_cart', []);
        $grandTotal = collect($cart)->sum('jml_harga');

        return view('backend.v_penjualan.index', [
            'judul' => 'Penjualan',
            'noNota' => $noNota,
            'produk' => $produk,
            'cart' => $cart,
            'grandTotal' => $grandTotal
        ]);
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:tbl_produk,id_produk',
            'qty' => 'required|integer|min:1'
        ]);

        $produk = Produk::findOrFail($request->id_produk);

        if ($request->qty > $produk->stock) {
            return redirect()->back()->with('error', 'Stock tidak mencukupi');
        }

        $cart = session()->get('penjualan_cart', []);
        $key = array_search($request->id_produk, array_column($cart, 'id_produk'));

        if ($key !== false) {
            $newQty = $cart[$key]['qty'] + $request->qty;
            if ($newQty > $produk->stock) {
                return redirect()->back()->with('error', 'Stock tidak mencukupi untuk menambah qty');
            }
            $cart[$key]['qty'] = $newQty;
            $cart[$key]['jml_harga'] = $cart[$key]['harga_jual'] * $cart[$key]['qty'];
        } else {
            $cart[] = [
                'id_produk' => $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'harga_jual' => $produk->harga_jual,
                'qty' => $request->qty,
                'jml_harga' => $produk->harga_jual * $request->qty
            ];
        }

        session()->put('penjualan_cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan');
    }

    public function removeFromCart($index)
    {
        $cart = session()->get('penjualan_cart', []);
        if (isset($cart[$index])) {
            unset($cart[$index]);
            $cart = array_values($cart);
            session()->put('penjualan_cart', $cart);
        }
        return redirect()->back()->with('success', 'Produk berhasil dihapus');
    }

    public function clearCart()
    {
        session()->forget('penjualan_cart');
        return redirect()->route('backend.penjualan.index')->with('success', 'Cart berhasil dikosongkan');
    }

    public function getProdukByBarcode(Request $request)
    {
        $barcode = $request->input('barcode');
        $produk = Produk::where('id_produk', $barcode)
            ->orWhere('barcode', $barcode)
            ->orWhere('nama_produk', 'like', '%' . $barcode . '%')
            ->first();

        if ($produk) {
            return response()->json([
                'success' => true,
                'produk' => [
                    'id_produk' => $produk->id_produk,
                    'nama_produk' => $produk->nama_produk,
                    'harga_jual' => $produk->harga_jual,
                    'stock' => $produk->stock,
                    'satuan' => $produk->satuan ?? 'Pcs'
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Produk tidak ditemukan'
        ]);
    }

    public function store(Request $request)
    {
        $cart = session()->get('penjualan_cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Silakan tambahkan produk terlebih dahulu');
        }

        $validatedData = $request->validate([
            'no_jual' => 'required|max:20|unique:tbl_jual_head,no_jual',
            'tgl_jual' => 'required|date',
            'keterangan' => 'nullable|max:128',
            'jml_bayar' => 'required|integer|min:0'
        ]);

        $grandTotal = collect($cart)->sum('jml_harga');
        $kembalian = $request->jml_bayar - $grandTotal;

        if ($kembalian < 0) {
            return redirect()->back()->with('error', 'Jumlah bayar tidak mencukupi');
        }

        DB::beginTransaction();
        try {
            $validatedData['id_user'] = auth()->user()->userid;
            $validatedData['total'] = $grandTotal;
            $validatedData['jml_bayar'] = $request->jml_bayar;
            $validatedData['kembali'] = $kembalian;

            $jualHead = JualHead::create($validatedData);

            foreach ($cart as $item) {
                JualDetail::create([
                    'no_jual' => $jualHead->no_jual,
                    'id_produk' => $item['id_produk'],
                    'nama_produk' => $item['nama_produk'],
                    'qty' => $item['qty'],
                    'harga_jual' => $item['harga_jual'],
                    'jml_harga' => $item['jml_harga']
                ]);

                $produk = Produk::find($item['id_produk']);
                if ($produk) {
                    $produk->stock -= $item['qty'];
                    $produk->save();
                }
            }

            session()->forget('penjualan_cart');
            DB::commit();
            return redirect()->route('backend.penjualan.index')->with('success', 'Penjualan berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $jualHead = JualHead::with(['jualDetail', 'user'])->findOrFail($id);
        return view('backend.v_penjualan.show', [
            'judul' => 'Detail Penjualan',
            'show' => $jualHead
        ]);
    }

    public function indexList()
    {
        $penjualan = JualHead::with(['user'])->orderBy('tgl_jual', 'desc')->get();
        return view('backend.v_penjualan.list', [
            'judul' => 'Daftar Penjualan',
            'index' => $penjualan
        ]);
    }
}
