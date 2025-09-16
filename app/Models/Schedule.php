<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'teacher_id',
        'student_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

    // Mapping integer -> nama hari
    public const HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    // Accessor agar API response menampilkan string hari
    public function getHariTextAttribute()
    {
        return self::HARI[$this->hari] ?? null;
    }

    protected $appends = ['hari_text'];

    // Accessor untuk jam_mulai
    public function getJamMulaiAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('H:i');
    }

    // Accessor untuk jam_selesai
    public function getJamSelesaiAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('H:i');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
