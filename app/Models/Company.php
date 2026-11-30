<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_perusahaan',
        'group_perusahaan',
        'alamat',
    ];

    public function commissioningReports()
    {
        return $this->hasMany(CommissioningReport::class);
    }
}