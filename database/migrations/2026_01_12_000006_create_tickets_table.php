<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateTicketsTable extends Migration
{
    public function up()
    {
        // Schema::create('tickets', function (Blueprint $table) {
        //     $table->id('ticket_id');
        //     $table->foreignId('passenger_id')->references('passenger_id')->on('passengers');
        //     $table->foreignId('route_id')->references('route_id')->on('routes');
        //     $table->date('date_of_travel')->nullable();
        //     $table->float('fare_amount')->nullable();
        // });

        // Trigger to update revenue
    //     DB::unprepared('
    //         CREATE TRIGGER update_revenue_after_ticket
    //         AFTER INSERT ON tickets
    //         FOR EACH ROW
    //         BEGIN
    //             UPDATE revenue
    //             SET 
    //                 total_passengers = total_passengers + 1,
    //                 total_amount = total_amount + NEW.fare_amount
    //             WHERE route_id = NEW.route_id;

    //             IF ROW_COUNT() = 0 THEN
    //                 INSERT INTO revenue (route_id, total_passengers, total_amount)
    //                 VALUES (NEW.route_id, 1, NEW.fare_amount);
    //             END IF;
    //         END
    //     ');
    }

    public function down()
    {
        DB::unprepared('DROP TRIGGER IF EXISTS update_revenue_after_ticket');
        Schema::dropIfExists('tickets');
    }
}
