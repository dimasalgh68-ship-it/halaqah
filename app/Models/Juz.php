<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Juz extends Model
{
    use HasFactory;

    protected $table = 'juz';
    protected $fillable = ['number', 'name_arabic', 'name_latin'];

    public function surahs()
    {
        return $this->hasMany(Surah::class);
    }

    public function memorizations()
    {
        return $this->hasMany(Memorization::class);
    }
}
