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
       Schema::create('barangs', function (Blueprint $table) {
        $table->id();
        $table->string('kode_barang')->unique(); // Contoh: BRG-001
        $table->string('nama_barang');
        $table->string('kategori')->nullable();
        $table->integer('stok')->default(0);
        $table->integer('harga_barang')->default(0);
        $table->integer('rating')->default(0);
        $table->string('foto')->nullable();
        $table->decimal('harga_beli', 15, 2)->nullable();
        $table->decimal('harga_jual', 15, 2)->nullable();
        $table->date('tanggal_masuk')->nullable();
        $table->string('foto_barang')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->dropColumn(['tanggal_masuk', 'foto_ektp']);
        });
    }
};
