<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments'; // ✅ Set correct table name

    protected $fillable = [
        'name',
        'image',
        'description',
        'quantity',
        'maintenance_day',
    ];
}
