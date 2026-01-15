<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_jual_detail', function (Blueprint $table) {
            $table->id();
            $table->string('no_jual', 20)->nullable();
            $table->string('id_produk', 20)->nullable();
            $table->string('nama_produk', 128)->nullable();
            $table->integer('qty');
            $table->integer('harga_jual');
            $table->integer('jml_harga');
            
            $table->foreign('no_jual')->references('no_jual')->on('tbl_jual_head');
            $table->foreign('id_produk')->references('id_produk')->on('tbl_produk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_jual_detail');
    }
};
