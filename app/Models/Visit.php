<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'visit_time',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
