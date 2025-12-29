<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'desk_id',
        'user_name',
        'date',
        'start_time',
        'end_time'
    ];

    public function desk()
    {
        return $this->belongsTo(Desk::class);
    }
}
