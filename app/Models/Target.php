<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'halaqah_id',
        'academic_year_id',
        'target_type',
        'target_juz',
        'target_ayat',
        'deadline',
        'description',
        'achieved_at',
        'reward_granted_at'
    ];

    protected $casts = [
        'deadline' => 'date',
        'target_juz' => 'decimal:2',
        'achieved_at' => 'datetime',
        'reward_granted_at' => 'datetime'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function halaqah()
    {
        return $this->belongsTo(Halaqah::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    // Get the targetable (student or halaqah)
    public function targetable()
    {
        if ($this->target_type === 'per_santri') {
            return $this->student();
        }
        return $this->halaqah();
    }
}
