<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Train extends Model
{
    use HasFactory;

     public $timestamps = false;
    protected $table = 'trains';
    protected $primaryKey = 'train_id';
    protected $fillable = ['train_number', 'capacity'];

        public function routes() {
        return $this->hasMany(Route::class,'train_id');
    }
}
