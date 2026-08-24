<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('deposits', function (Blueprint $table) {
            $table->timestamp('credited_at')->nullable()->after('confirmation_status');
        });

        DB::table('deposits')
            ->where('confirmation_status', 'confirmed')
            ->update(['credited_at' => DB::raw('created_at')]);
    }

    public function down()
    {
        Schema::table('deposits', function (Blueprint $table) {
            $table->dropColumn('credited_at');
        });
    }
};
