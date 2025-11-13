<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('history', function (Blueprint $table) {
            $table->id();
            $table->string('module');   // ex. "Alphalist Records", "Personnel Records"
            $table->string('action');   // ex. "Created", "Updated", "Deleted"
            $table->text('details');    // ex. "Deleted Alphalist: Juan Dela Cruz"
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('history');
    }
};
