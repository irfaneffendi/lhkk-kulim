<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSeenReviewColumnsToKegiatanTable extends Migration
{
    public function up()
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->boolean('seen_review_camat')->default(false)->after('review_sekcam');
            $table->boolean('seen_review_sekcam')->default(false)->after('seen_review_camat');
        });
    }

    public function down()
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dropColumn(['seen_review_camat', 'seen_review_sekcam']);
        });
    }
}
