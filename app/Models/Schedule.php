<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

     public $timestamps = false;
    protected $table = 'schedule';
    protected $primaryKey = 'schedule_id';
    protected $fillable = ['route_id', 'departure_time', 'arrival_time', 'day_of_week'];

    public function route() {
        return $this->belongsTo(Route::class, 'route_id');
    }
}
