<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoutesTable extends Migration
{
    public function up()
    {
    //    Schema::create('routes', function (Blueprint $table) {
    // $table->id('route_id');
    // $table->unsignedBigInteger('train_id');
    // $table->foreign('train_id')->references('train_id')->on('trains');

    // $table->unsignedBigInteger('source_station');
    // $table->foreign('source_station')->references('station_id')->on('stations');

    // $table->unsignedBigInteger('destination_station');
    // $table->foreign('destination_station')->references('station_id')->on('stations');

    // $table->float('total_distance')->nullable();
// });


    }

    public function down()
    {
        Schema::dropIfExists('routes');
    }
}
