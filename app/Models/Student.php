<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'age', 'gender','address','phone'];
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class);
    }
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    public function homeworks()
    {
        return $this->belongsToMany(Homework::class);
    }
}
