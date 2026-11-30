<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommissioningReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'judul_laporan',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    // Tambahkan relasi ini (One to Many)
    public function visualReports()
    {
        return $this->hasMany(VisualReport::class);
    }
    public function items()
{
    return $this->hasMany(ReportItem::class);
}
}