<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Helpers\ImageHelper;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::orderBy('id_produk', 'desc')->get();
        return view('backend.v_produk.index', [
            'judul' => 'Data Produk',
            'index' => $produk
        ]);
    }

    public function create()
    {
        $lastProduk = Produk::where('id_produk', 'like', 'PR%')
            ->orderBy('id_produk', 'desc')
            ->first();
        
        if ($lastProduk && preg_match('/^PR(\d+)$/', $lastProduk->id_produk, $matches)) {
            $nextNumber = (int)$matches[1] + 1;
        } else {
            $nextNumber = 1;
        }
        
        $idProduk = 'PR' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        while (Produk::where('id_produk', $idProduk)->exists()) {
            $nextNumber++;
            $idProduk = 'PR' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        }
        
        return view('backend.v_produk.create', [
            'judul' => 'Tambah Produk',
            'idProduk' => $idProduk
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id_produk' => 'required|max:20|unique:tbl_produk,id_produk',
            'nama_produk' => 'required|max:128',
            'harga_jual' => 'required|integer',
            'stock' => 'required|integer',
            'satuan' => 'nullable|max:20',
            'stock_min' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ], $messages = [
            'gambar.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'gambar.max' => 'Ukuran file gambar Maksimal adalah 1024 KB.'
        ]);

        if ($request->file('gambar')) {
            $file = $request->file('gambar');
            $extension = $file->getClientOriginalExtension();
            $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $directory = 'storage/img-produk/';
            ImageHelper::uploadAndResize($file, $directory, $originalFileName, 800, null);
            $validatedData['gambar'] = $originalFileName;
        }

        $validatedData['harga_beli'] = $validatedData['harga_beli'] ?? 0;
        Produk::create($validatedData);
        return redirect()->route('backend.produk.index')->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id)
    {
        $produk = Produk::findOrFail($id);
        return view('backend.v_produk.show', [
            'judul' => 'Detail Produk',
            'show' => $produk
        ]);
    }

    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);
        return view('backend.v_produk.edit', [
            'judul' => 'Ubah Produk',
            'edit' => $produk
        ]);
    }

    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);
        $rules = [
            'id_produk' => 'required|max:20|unique:tbl_produk,id_produk,' . $id . ',id_produk',
            'nama_produk' => 'required|max:128',
            'harga_jual' => 'required|integer',
            'stock' => 'required|integer',
            'satuan' => 'nullable|max:20',
            'stock_min' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ];
        $messages = [
            'gambar.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'gambar.max' => 'Ukuran file gambar Maksimal adalah 1024 KB.'
        ];
        $validatedData = $request->validate($rules, $messages);

        if ($request->file('gambar')) {
            if ($produk->gambar) {
                $oldImagePath = public_path('storage/img-produk/') . $produk->gambar;
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $file = $request->file('gambar');
            $extension = $file->getClientOriginalExtension();
            $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $directory = 'storage/img-produk/';
            ImageHelper::uploadAndResize($file, $directory, $originalFileName, 800, null);
            $validatedData['gambar'] = $originalFileName;
        }

        if (!isset($validatedData['harga_beli'])) {
            $validatedData['harga_beli'] = $produk->harga_beli ?? 0;
        }
        $produk->update($validatedData);
        return redirect()->route('backend.produk.index')->with('success', 'Data berhasil diperbaharui');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        if ($produk->gambar) {
            $oldImagePath = public_path('storage/img-produk/') . $produk->gambar;
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        $produk->delete();
        return redirect()->route('backend.produk.index')->with('success', 'Data berhasil dihapus');
    }
}
