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
    Schema::table('barang', function (Blueprint $table) {
        $table->integer('stok_awal')->default(0)->after('nama_barang');
    });

    Schema::table('peminjamans', function (Blueprint $table) {
        $table->integer('jumlah_kembali')->default(0);
        $table->string('status')->default('Dipinjam'); 
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            //
        });
    }
};
