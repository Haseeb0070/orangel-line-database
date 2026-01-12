<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStationsTable extends Migration
{
    public function up()
    {
        // Schema::create('stations', function (Blueprint $table) {
        //     $table->id('station_id'); // BIGINT UNSIGNED primary key
        //     $table->string('station_name');
        //     $table->time('opening_time')->nullable();
        //     $table->time('closing_time')->nullable();
        // });

    }

    public function down()
    {
        Schema::dropIfExists('stations');
    }
}
