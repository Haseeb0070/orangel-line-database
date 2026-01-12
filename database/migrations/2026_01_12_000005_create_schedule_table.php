<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScheduleTable extends Migration
{
    public function up()
    {
        // Schema::create('schedule', function (Blueprint $table) {
        //     $table->id('schedule_id');
        //     $table->unsignedBigInteger('route_id');
        //     $table->foreign('route_id')->references('route_id')->on('routes');
        //     $table->time('departure_time')->nullable();
        //     $table->time('arrival_time')->nullable();
        //     $table->string('day_of_week', 20)->nullable();
        // });
    }

    public function down()
    {
        Schema::dropIfExists('schedule');
    }
}
