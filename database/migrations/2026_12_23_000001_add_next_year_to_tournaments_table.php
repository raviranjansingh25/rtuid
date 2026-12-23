<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tournaments', function (Blueprint $table) {
            if (!Schema::hasColumn('tournaments', 'next_year')) {
                $table->tinyInteger('next_year')->default(0)->after('end_date');
            }
        });
    }

    public function down()
    {
        Schema::table('tournaments', function (Blueprint $table) {
            if (Schema::hasColumn('tournaments', 'next_year')) {
                $table->dropColumn('next_year');
            }
        });
    }
};
