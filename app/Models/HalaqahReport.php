<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HalaqahReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'halaqah_id',
        'ustadz_id',
        'month',
        'year',
        'total_students',
        'total_setoran',
        'avg_attendance',
        'notes',
        'status',
        'submitted_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'avg_attendance' => 'decimal:2'
    ];

    public function halaqah()
    {
        return $this->belongsTo(Halaqah::class);
    }

    public function ustadz()
    {
        return $this->belongsTo(User::class, 'ustadz_id');
    }
}
