<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone'];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'registrations')
                    ->withTimestamps();
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}