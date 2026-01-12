<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRevenueTable extends Migration
{
    public function up()
    {
        // Schema::create('revenue', function (Blueprint $table) {
        //     $table->id('revenue_id');
        //     $table->foreignId('route_id')->nullable()->references('route_id')->on('routes');
        //     $table->integer('total_passengers')->nullable();
        //     $table->float('total_amount')->nullable();
        // });
    }

    public function down()
    {
        Schema::dropIfExists('revenue');
    }
}
