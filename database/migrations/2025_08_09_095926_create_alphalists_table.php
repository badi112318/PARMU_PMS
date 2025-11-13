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
        Schema::create('alphalists', function (Blueprint $table) {
            $table->id();
            $table->string('rank')->nullable();
            $table->string('last_name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('qual')->nullable();
            $table->string('badge_number')->nullable();
            $table->date('birthdate')->nullable();
            $table->date('date_entered_service')->nullable();
            $table->string('designation')->nullable();
            $table->date('designation_date')->nullable();
            $table->date('last_promotion_date')->nullable();
            $table->string('degree_course')->nullable();
            $table->string('trainigs')->nullable();
            $table->string('pstatus')->nullable();
            $table->date('pstatus_date')->nullable();
            $table->string('rank_status')->nullable();
            $table->string('unit')->nullable();
            $table->string('sub_unit')->nullable();
            $table->string('station')->nullable();
            $table->string('gender')->nullable();
            $table->string('civil_status')->nullable();
            $table->string('religion')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('tin')->nullable();
            $table->string('gsis_number')->nullable();
            $table->string('philhealth_number')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alphalists');
    }
};
