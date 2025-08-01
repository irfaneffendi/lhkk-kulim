<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up()
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            // Drop foreign key lama (pastikan nama benar)
            $table->dropForeign(['bidang_id']);

            // Ubah kolom jadi not nullable
            $table->unsignedBigInteger('bidang_id')->nullable(false)->change();

            // Tambah lagi foreign key-nya kalau dibutuhkan
            $table->foreign('bidang_id')->references('id')->on('bidang')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dropForeign(['bidang_id']);
            $table->unsignedBigInteger('bidang_id')->nullable()->change();
            $table->foreign('bidang_id')->references('id')->on('bidang')->onDelete('set null');
        });
    }
};
