<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('admin_blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_blogs', 'read_time')) {
                $table->string('read_time', 100)->nullable()->after('publish_date');
            }
        });
    }

    public function down()
    {
        Schema::table('admin_blogs', function (Blueprint $table) {
            if (Schema::hasColumn('admin_blogs', 'read_time')) {
                $table->dropColumn('read_time');
            }
        });
    }
};
