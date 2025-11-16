<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sarpras extends Model
{
    use SoftDeletes;

    protected $table = 'sarpras';

    protected $fillable = [
        'name',
        'description',
        'location',
        'latitude',
        'longitude',
        'condition',
        'purchase_date',
        'price',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'price' => 'decimal:2',
    ];
}
