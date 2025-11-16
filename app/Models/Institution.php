<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    protected $fillable = [
        'name',
        'type',
        'category',
        'province',
        'city',
        'district',
        'address',
        'phone',
        'email',
        'website',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relationship: laporan yang diteruskan ke instansi ini
     */
    public function forwardedReports()
    {
        return $this->hasMany(Report::class, 'forwarded_to_institution_id');
    }

    /**
     * Scope: hanya instansi yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: filter berdasarkan tipe
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: filter berdasarkan provinsi
     */
    public function scopeProvince($query, $province)
    {
        return $query->where('province', $province);
    }
}
