<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Timetable extends Model
{
     use HasFactory;

    protected $fillable = ['grade','day','period','subject','teacher_name'];
}
