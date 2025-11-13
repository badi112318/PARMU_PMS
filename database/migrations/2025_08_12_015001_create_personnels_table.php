<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonnelsTable extends Migration
{
    public function up()
    {
        Schema::create('personnels', function (Blueprint $table) {
            $table->id();
            $table->string('rank')->nullable();
            $table->string('name');
            $table->date('birthdate')->nullable();
            $table->integer('age')->nullable();
            $table->string('unit')->nullable();
            $table->string('sub_unit')->nullable();
            $table->string('designation')->nullable();
            $table->string('designation_status')->nullable();
            $table->string('pstatus')->nullable();
            $table->string('education')->nullable();
            $table->string('eligibility')->nullable();
            $table->string('training')->nullable();
            $table->date('date_entered_service')->nullable();
            $table->string('time_in_grade')->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('personnels');
    }
}
