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
    Schema::create('pegawais', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('email')->unique();
        $table->string('no_hp');
        $table->text('alamat')->nullable();
        $table->string('jenis_kelamin');
        $table->date('tanggal_lahir');
        $table->string('jabatan');
        $table->date('tanggal_masuk');
        $table->decimal('gaji', 15, 2); // Untuk menyimpan angka mata uang
        $table->string('foto_ktp');
        $table->string('foto')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
