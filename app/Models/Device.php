<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
    'kode_perangkat',
    'nama_perangkat',
    'kategori',
    'lokasi',
    'status',
    'ratio',          // <-- Tambahan
    'power_kw',       // <-- Tambahan
    'accessories',    // <-- Tambahan
];
}