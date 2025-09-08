<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classname extends Model
{
    protected $table = 'classname';
    protected $fillable = ['title', 'description', 'time', 'days'];

    public function bookings()
    {
        return $this->hasMany(BookedClass::class, 'class_id');
    }
}
