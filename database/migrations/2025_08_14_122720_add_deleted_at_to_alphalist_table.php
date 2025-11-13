<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('alphalists', function (Blueprint $table) {
            $table->softDeletes(); // magdadagdag ng deleted_at column
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('alphalists', function (Blueprint $table) {
            $table->dropSoftDeletes(); // tatanggalin ang deleted_at column
        });
    }
};
