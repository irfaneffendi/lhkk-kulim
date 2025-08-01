<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('sub_kegiatan', function (Blueprint $table) {
            $table->foreignId('unit_kerja_id')
                  ->nullable()
                  ->after('nama')
                  ->constrained('unit_kerja')
                  ->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::table('sub_kegiatan', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
            $table->dropColumn('unit_kerja_id');
        });
    }
};
