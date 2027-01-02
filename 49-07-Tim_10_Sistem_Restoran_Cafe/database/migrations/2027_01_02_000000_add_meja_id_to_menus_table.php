<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Boleh kosong. Meja yang masih dipakai menu tidak bisa dihapus.
        Schema::table('menus', function (Blueprint $table) {
            $table->foreignId('meja_id')->nullable()->constrained('meja');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropConstrainedForeignId('meja_id');
        });
    }
};
