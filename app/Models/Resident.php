<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Resident extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable =[
        'user_id',
        'avatar'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reports()
    {
        //satu rsidents bisa memiliki banyak laporan
        return $this->hasMany(Report::class);
    }

    /**
     * Proxy name dan email ke user terkait agar kompatibel
     */
    public function getNameAttribute()
    {
        return $this->user->name ?? null;
    }

    public function getEmailAttribute()
    {
        return $this->user->email ?? null;
    }
}
