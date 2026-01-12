<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Passenger extends Model
{
     public $timestamps = false;
    protected $table = 'passengers';
    protected $primaryKey = 'passenger_id';
    protected $fillable = ['name', 'age', 'gender'];
        public function tickets() {
        return $this->hasMany(Ticket::class,'passenger_id');
    }

}
