<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

     public $timestamps = false;
    protected $table = 'stations';
    protected $primaryKey = 'station_id';
    protected $fillable = ['station_name', 'opening_time', 'closing_time'];

    public function routesAsSource() {
        return $this->hasMany(Route::class,'source_station');
    }

    public function routesAsDestination() {
        return $this->hasMany(Route::class,'destination_station');
    }
}
