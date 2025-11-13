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
    Schema::table('alphalists', function (Blueprint $table) {
        $table->string('pagibig_number')->nullable()->after('philhealth_number');
    });
}

public function down()
{
    Schema::table('alphalists', function (Blueprint $table) {
        $table->dropColumn('pagibig_number');
    });
}
};
