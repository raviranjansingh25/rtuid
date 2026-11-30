<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCourseSubtitleToMeritBatches extends Migration
{
    public function up()
    {
        if (Schema::hasTable('merit_certificate_batches') && !Schema::hasColumn('merit_certificate_batches', 'course_subtitle')) {
            Schema::table('merit_certificate_batches', function (Blueprint $table) {
                $table->string('course_subtitle')->nullable()->after('course_title');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('merit_certificate_batches') && Schema::hasColumn('merit_certificate_batches', 'course_subtitle')) {
            Schema::table('merit_certificate_batches', function (Blueprint $table) {
                $table->dropColumn('course_subtitle');
            });
        }
    }
}
