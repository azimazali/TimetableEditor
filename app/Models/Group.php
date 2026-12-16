<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    public $table = 'groups';
    
    protected $fillable = [
        'name',
        'part',
    ];

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }
}


