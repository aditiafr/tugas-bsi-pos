<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_produk', function (Blueprint $table) {
            $table->string('id_produk', 20)->primary();
            $table->string('barcode', 25)->nullable();
            $table->string('nama_produk', 128)->nullable();
            $table->integer('harga_beli');
            $table->integer('harga_jual');
            $table->integer('stock');
            $table->string('satuan', 20)->nullable();
            $table->integer('stock_min');
            $table->string('gambar', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_produk');
    }
};
