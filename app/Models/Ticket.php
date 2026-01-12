<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

     public $timestamps = false;
    protected $table = 'tickets';
    protected $primaryKey = 'ticket_id';
    protected $fillable = ['passenger_id', 'route_id', 'date_of_travel', 'fare_amount'];

    public function passenger() {
        return $this->belongsTo(Passenger::class, 'passenger_id');
    }

    public function route() {
        return $this->belongsTo(Route::class, 'route_id');
    }
}
