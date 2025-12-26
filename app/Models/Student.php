<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'nis',
        'classroom',
        'asrama',
        'phone',
        'status',
        'halaqah_id',
        'target_juz',
        'last_setoran_date',
        'total_ayat_memorized',
        'total_juz_completed'
    ];

    protected $casts = [
        'last_setoran_date' => 'date',
        'target_juz' => 'decimal:2',
        'total_juz_completed' => 'decimal:2'
    ];

    public function memorizations()
    {
        return $this->hasMany(Memorization::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function halaqah()
    {
        return $this->belongsTo(Halaqah::class);
    }

    public function targets()
    {
        return $this->hasMany(Target::class);
    }

    // Calculate progress percentage
    public function getProgressPercentageAttribute()
    {
        if (!$this->target_juz || $this->target_juz == 0) {
            return 0;
        }
        return min(100, round(($this->total_juz_completed / $this->target_juz) * 100, 2));
    }

    // Get days since last setoran
    public function getDaysSinceLastSetoranAttribute()
    {
        if (!$this->last_setoran_date) {
            return null;
        }
        return now()->diffInDays($this->last_setoran_date);
    }

    // Check if student is below target
    public function isBelowTarget()
    {
        if (!$this->target_juz) {
            return false;
        }
        // Simple check: if less than 50% of target
        return $this->progress_percentage < 50;
    }

    // Update progress after new memorization
    public function updateProgress()
    {
        // Sum Ziyadah (new memorization) ayat counts
        $totalAyat = $this->memorizations()
            ->where('jenis', 'Ziyadah')
            ->sum('ayat_count');
        
        $this->total_ayat_memorized = $totalAyat;
        // Approximate conversion: 200 ayat per juz (adjust if you have precise mapping)
        $this->total_juz_completed = round($totalAyat / 200, 2);
        $this->last_setoran_date = $this->memorizations()->latest('tanggal')->first()?->tanggal;
        $this->save();
    }
}
