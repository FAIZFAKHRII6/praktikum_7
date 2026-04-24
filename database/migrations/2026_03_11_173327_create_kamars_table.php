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
        // Nama tabel diubah menjadi 'kamar' sesuai instruksi (a)
        Schema::create('kamar', function (Blueprint $table) {
            // a. Id
            $table->id();
            
            // b. No Kamar (KMR-001)
            $table->string('no_kamar')->unique();
            
            // c. Nama Kamar
            $table->string('nama_kamar');
            
            // d. Lantai Kamar
            $table->integer('lantai_kamar');
            
            // e. Foto Kamar
            $table->string('foto_kamar')->nullable();
            
            // f. Harga Kamar
            $table->bigInteger('harga_kamar');
            
            // g. Status Kamar (Kosong / Terisi)
            // Menggunakan enum agar pilihan data konsisten di database
            $table->enum('status_kamar', ['Kosong', 'Terisi'])->default('Kosong');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};