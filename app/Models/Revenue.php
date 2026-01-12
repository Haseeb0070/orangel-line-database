<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revenue extends Model
{
    use HasFactory;

     public $timestamps = false;
    protected $table = 'revenue';
    protected $primaryKey = 'revenue_id';
    protected $fillable = ['route_id', 'total_passengers', 'total_amount'];

    public function route() {
        return $this->belongsTo(Route::class, 'route_id');
    }
}
