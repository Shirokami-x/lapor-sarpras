<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Resident;
use App\Models\ReportCategory;
use App\Models\ReportStatus;
use App\Models\User;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'resident_id',
        'user_id', // <== tambahan agar bisa mass-assignment user_id
        'reporter_name', // Nama kontak pelapor (opsional, override dari user)
        'reporter_email', // Email kontak pelapor (opsional, override dari user)
        'reporter_phone', // Telepon kontak pelapor (opsional, override dari user)
        'report_category_id',
        'custom_category', // kategori custom untuk "Lainnya"
        'title',
        'description',
        'image',
        'latitude',
        'longitude',
        'address',
        // fields tambahan yang dipakai di controller/store
        'classification',
        'occurred_at',
        'location_text',
        'institution_target',
        'is_anonymous',
        'assigned_to',
        'assigned_at',
        'forwarded_to_institution_id',
        'forwarded_at',
        'forwarding_notes',
    ];

    /**
     * Casts & dates
     */
    protected $casts = [
        'is_anonymous' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
        'occurred_at' => 'datetime',
        'assigned_at' => 'datetime',
        'forwarded_at' => 'datetime',
    ];

    /**
     * Relationship: satu laporan dimiliki oleh satu resident
     */
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * Relationship: laporan mungkin terkait langsung ke user (jika ada)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Petugas yang mengambil (assign) laporan
     */
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Instansi yang menerima penerusan laporan
     */
    public function forwardedToInstitution()
    {
        return $this->belongsTo(Institution::class, 'forwarded_to_institution_id');
    }

    /**
     * Relationship: satu laporan dimiliki oleh satu kategori
     */
    public function category()
    {
        return $this->belongsTo(ReportCategory::class, 'report_category_id');
    }

    /**
     * Relationship: satu laporan punya banyak status (history)
     */
    public function statuses()
    {
        return $this->hasMany(ReportStatus::class);
    }

    /**
     * Relationship: status terbaru dari laporan ini
     */
    public function latestStatus()
    {
        return $this->hasOne(ReportStatus::class)->latestOfMany();
    }
}
