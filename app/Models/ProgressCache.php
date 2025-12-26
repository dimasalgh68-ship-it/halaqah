<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressCache extends Model
{
    protected $fillable = [
        'student_id',
        'total_ayat',
        'total_juz',
        'percentage_target',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}