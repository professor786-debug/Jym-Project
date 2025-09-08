<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookedClass extends Model
{
    protected $table = 'bookedclass';
    protected $fillable = ['class_id', 'user_name', 'user_email'];

    public function class()
    {
        return $this->belongsTo(Classname::class, 'class_id');
    }
}
