<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Indexes have been applied
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tmarkah', function (Blueprint $table) {
            $table->dropIndex('idx_tmarkah_nokp');
            $table->dropIndex('idx_tmarkah_purata');
            $table->dropIndex('idx_tmarkah_tahunnilai');
            $table->dropIndex('idx_tmarkah_calonapc');
        });

        Schema::table('tpegawai', function (Blueprint $table) {
            $table->dropIndex('idx_tpegawai_kodptj');
            $table->dropIndex('idx_tpegawai_nama');
        });
    }
};
