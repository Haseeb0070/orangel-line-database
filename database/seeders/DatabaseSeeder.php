<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        DB::table('passengers')->insert([
    ['name'=>'Muhammad Haseeb','age'=>19,'gender'=>'Male'],
    ['name'=>'Umer Farooq','age'=>20,'gender'=>'Male'],
    ['name'=>'Ayesha Khan','age'=>18,'gender'=>'Female'],
    ['name'=>'Ali Raza','age'=>22,'gender'=>'Male'],
    ['name'=>'Fatima Noor','age'=>21,'gender'=>'Female'],
]);
        DB::table('trains')->insert([
    ['train_number'=>'OL-001','capacity'=>300],
    ['train_number'=>'OL-002','capacity'=>280],
    ['train_number'=>'OL-003','capacity'=>320],
]);
DB::table('stations')->insert([
    ['station_name'=>'Ali Town','opening_time'=>'06:00:00','closing_time'=>'23:00:00'],
    ['station_name'=>'Thokar Niaz Baig','opening_time'=>'06:00:00','closing_time'=>'23:00:00'],
    ['station_name'=>'Canal View','opening_time'=>'06:00:00','closing_time'=>'23:00:00'],
    ['station_name'=>'Wahdat Road','opening_time'=>'06:00:00','closing_time'=>'23:00:00'],
    ['station_name'=>'Lakshmi Chowk','opening_time'=>'06:00:00','closing_time'=>'23:00:00'],
]);
DB::table('routes')->insert([
    ['train_id'=>1,'source_station'=>1,'destination_station'=>3,'total_distance'=>12],
    ['train_id'=>2,'source_station'=>3,'destination_station'=>4,'total_distance'=>9],
    ['train_id'=>3,'source_station'=>4,'destination_station'=>5,'total_distance'=>7],
    ['train_id'=>1,'source_station'=>2,'destination_station'=>5,'total_distance'=>20],
]);
DB::table('schedule')->insert([
    ['route_id'=>1,'departure_time'=>'06:30:00','arrival_time'=>'07:00:00','day_of_week'=>'Monday'],
    ['route_id'=>2,'departure_time'=>'08:00:00','arrival_time'=>'08:30:00','day_of_week'=>'Tuesday'],
    ['route_id'=>3,'departure_time'=>'10:00:00','arrival_time'=>'10:25:00','day_of_week'=>'Wednesday'],
    ['route_id'=>4,'departure_time'=>'15:00:00','arrival_time'=>'15:50:00','day_of_week'=>'Friday'],
]);
DB::table('tickets')->insert([
    ['passenger_id'=>1,'route_id'=>1,'date_of_travel'=>'2026-01-12','fare_amount'=>40],
    ['passenger_id'=>2,'route_id'=>1,'date_of_travel'=>'2026-01-12','fare_amount'=>40],
    ['passenger_id'=>3,'route_id'=>2,'date_of_travel'=>'2026-01-13','fare_amount'=>35],
    ['passenger_id'=>4,'route_id'=>3,'date_of_travel'=>'2026-01-14','fare_amount'=>30],
    ['passenger_id'=>5,'route_id'=>4,'date_of_travel'=>'2026-01-15','fare_amount'=>50],
]);

    }
}
