<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Electromotor extends Model
{
    use HasFactory;

    protected $fillable = [
        'merk_motor',
        'type_motor',
        'power_kw',
        'serial_motor',
    ];
}