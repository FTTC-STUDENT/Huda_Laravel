<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    //
    protected $fillable = ['name', 'number', 'user_id'];

    public function user()
{
    return $this->belongsTo(User::class);
}
}
