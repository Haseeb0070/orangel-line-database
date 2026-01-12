<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainsTable extends Migration
{
    public function up()
    {
        // Schema::create('trains', function (Blueprint $table) {
        //     $table->id('train_id');
        //     $table->string('train_number', 50);
        //     $table->integer('capacity');
        // });
    }

    public function down()
    {
        Schema::dropIfExists('trains');
    }
}
