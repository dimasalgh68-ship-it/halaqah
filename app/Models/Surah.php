<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surah extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'name_arabic',
        'name_latin',
        'name_translation',
        'ayat_count',
        'revelation_place',
        'juz_id'
    ];

    public function juz()
    {
        return $this->belongsTo(Juz::class);
    }

    public function memorizations()
    {
        return $this->hasMany(Memorization::class);
    }
}
