<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    public $table = 'subjects';
    
    protected $fillable = [
        'subject_code',
        'subject_name',
        'lecturer_name',
        'lecturer_id',
    ];

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    public function getLecturerDisplayNameAttribute(): string
    {
        return $this->lecturer?->name ?? $this->lecturer_name ?? '—';
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }
}
