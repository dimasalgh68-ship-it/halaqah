<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memorization extends Model
{
    protected $fillable = [
        'student_id',
        'ustadz_id',
        'surah_id',
        'juz_id',
        'surah',
        'ayat_awal',
        'ayat_akhir',
        'ayat_count',
        'jenis',
        'nilai',
        'tanggal',
        'keterangan',
        'catatan_ustadz',
    ];

    public static function fluencyLevels()
    {
        return [
            'Mumtaz' => [
                'arabic' => 'ممتاز',
                'label' => 'Sangat Baik',
                'color' => '#059669', // emerald-600
                'bg' => '#d1fae5',
            ],
            'Jayyid Jiddan' => [
                'arabic' => 'جيد جدًا',
                'label' => 'Baik Sekali',
                'color' => '#2563eb', // blue-600
                'bg' => '#dbeafe',
            ],
            'Jayyid' => [
                'arabic' => 'جيد',
                'label' => 'Baik',
                'color' => '#4f46e5', // indigo-600
                'bg' => '#e0e7ff',
            ],
            'Maqbul' => [
                'arabic' => 'مقبول',
                'label' => 'Cukup',
                'color' => '#d97706', // amber-600
                'bg' => '#fef3c7',
            ],
            'Dhaif' => [
                'arabic' => 'ضعيف',
                'label' => 'Kurang',
                'color' => '#dc2626', // red-600
                'bg' => '#fee2e2',
            ],
        ];
    }

    public function getFluencyInfo()
    {
        $levels = self::fluencyLevels();
        return $levels[$this->nilai] ?? [
            'arabic' => $this->nilai ?? '-',
            'label' => $this->nilai ?? '-',
            'color' => '#4b5563',
            'bg' => '#f3f4f6',
        ];
    }

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function ustadz()
    {
        return $this->belongsTo(User::class, 'ustadz_id');
    }

    public function surah()
    {
        return $this->belongsTo(Surah::class);
    }

    public function juz()
    {
        return $this->belongsTo(Juz::class);
    }

    // Calculate ayat count automatically
    public static function boot()
    {
        parent::boot();

        static::saving(function ($memorization) {
            if ($memorization->ayat_awal && $memorization->ayat_akhir) {
                $memorization->ayat_count = ($memorization->ayat_akhir - $memorization->ayat_awal) + 1;
            }
        });

        // After saved, update student's progress (only for Ziyadah/new memorization)
        static::saved(function ($memorization) {
            if ($memorization->jenis === 'Ziyadah' && $memorization->student) {
                $memorization->student->updateProgress();
            }
        });

        // After deleted, update progress
        static::deleted(function ($memorization) {
            if ($memorization->student) {
                $memorization->student->updateProgress();
            }
        });
    }
}
