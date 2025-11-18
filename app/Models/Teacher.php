<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'gender', 'address', 'phone'];
    public function students()
    {
        return $this->belongsToMany(Student::class);
    }
    public function homeworks()
    {
        return $this->hasMany(Homework::class);
    }
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
