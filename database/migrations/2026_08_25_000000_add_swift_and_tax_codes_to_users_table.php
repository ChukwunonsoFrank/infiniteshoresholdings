<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('swift_code', 12)->nullable()->unique()->after('account_number');
            $table->string('tax_code', 10)->nullable()->unique()->after('swift_code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['swift_code']);
            $table->dropUnique(['tax_code']);
            $table->dropColumn(['swift_code', 'tax_code']);
        });
    }
};
