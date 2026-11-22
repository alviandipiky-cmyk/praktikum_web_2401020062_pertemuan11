<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->string('kode', 10)->unique()->after('id');
            $table->string('judul')->after('kode');
            $table->foreignId('kategori_id')
                ->after('judul')
                ->constrained('kategoris');
        });
    }

    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropUnique(['kode']);
            $table->dropColumn(['kode', 'judul', 'kategori_id']);
        });
    }
};
