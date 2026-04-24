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
        Schema::table('barangs', function (Blueprint $table) {
            if (!Schema::hasColumn('barangs', 'harga_barang')) {
                $table->integer('harga_barang')->default(0)->after('stok');
            }
            if (!Schema::hasColumn('barangs', 'rating')) {
                $table->integer('rating')->default(0)->after('harga_barang');
            }
            if (!Schema::hasColumn('barangs', 'foto')) {
                $table->string('foto')->nullable()->after('rating');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['harga_barang', 'rating', 'foto']);
        });
    }
};
