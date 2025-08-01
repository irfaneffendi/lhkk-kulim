<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('kegiatan', function (Blueprint $table) {
        $table->boolean('seen_review1')->default(false); // untuk review dari sekretaris
        $table->boolean('seen_review2')->default(false); // untuk review dari camat
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            //
        });
    }
};
