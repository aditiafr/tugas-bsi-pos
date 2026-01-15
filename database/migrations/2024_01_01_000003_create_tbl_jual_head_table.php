<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_jual_head', function (Blueprint $table) {
            $table->string('no_jual', 20)->primary();
            $table->date('tgl_jual');
            $table->integer('total');
            $table->string('keterangan', 128)->nullable();
            $table->integer('jml_bayar');
            $table->integer('kembali');
            $table->integer('id_user')->nullable();

            $table->foreign('id_user')->references('userid')->on('tbl_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_jual_head');
    }
};
