<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Office extends Model {
    protected $fillable = ['location_id','name'];
    public function location() { return $this->belongsTo(Location::class); }
    public function desks() { return $this->hasMany(Desk::class); }
}