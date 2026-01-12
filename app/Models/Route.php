<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

     public $timestamps = false;
    protected $table = 'routes';
    protected $primaryKey = 'route_id';
    protected $fillable = ['train_id', 'source_station', 'destination_station', 'total_distance'];

    // Relationships
    

    // public function source() {
    //     return $this->belongsTo(Station::class, 'source_station');
    // }

    // public function destination() {
    //     return $this->belongsTo(Station::class, 'destination_station');
    // }


      public function train() {
        return $this->belongsTo(Train::class,'train_id');
    }

    public function source() {
        return $this->belongsTo(Station::class,'source_station','station_id');
    }

    public function destination() {
        return $this->belongsTo(Station::class,'destination_station','station_id');}

    public function schedules() {
        return $this->hasMany(Schedule::class,'route_id');
    }

    public function tickets() {
        return $this->hasMany(Ticket::class,'route_id');
    }

    public function revenue() {
        return $this->hasOne(Revenue::class,'route_id');
    }

}

