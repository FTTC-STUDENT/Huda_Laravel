<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pk_location extends Model
{
    //
    use HasFactory;
    protected $table = 'pk_location';
    protected $fillable = [
        'city',
        'name',
        'country',
        'region'
    ];

}
