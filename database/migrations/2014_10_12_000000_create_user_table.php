<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_user', function (Blueprint $table) {
            $table->integer('userid')->primary();
            $table->string('username', 30)->nullable();
            $table->string('fullname', 100)->nullable();
            $table->string('password', 256)->nullable();
            $table->string('nohp', 20)->nullable();
            $table->string('address', 100)->nullable();
            $table->integer('level')->nullable();
            $table->string('foto', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_user');
    }
};
