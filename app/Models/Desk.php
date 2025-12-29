<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Desk extends Model {
    protected $fillable = ['office_id','name'];
    public function office() { return $this->belongsTo(Office::class); }
    public function reservations()
{
    return $this->hasMany(Reservation::class);
}

}