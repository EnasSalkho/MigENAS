<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeWork extends Model
{
    use HasFactory;
    protected $fillable = ['teacher_id',  'title', 'description'];
    public function students()
    {
        return $this->belongsToMany(Student::class);
    }
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
