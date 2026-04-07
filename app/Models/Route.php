<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'route_id', 'start_location', 'end_location',
        'number_of_stops', 'type', 'status'
    ];

    public function stops() {
        return $this->hasMany(Stop::class)->orderBy('sequence');
    }
    public function fare() {
        return $this->hasOne(Fare::class);
    }
}
