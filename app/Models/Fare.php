<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Fare extends Model
{
    protected $fillable = ['route_id', 'base_fare', 'peak_surcharge', 'weekend_rate'];

    public function route() {
        return $this->belongsTo(Route::class);
    }
}
