<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportItem extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function commissioningReport()
    {
        return $this->belongsTo(CommissioningReport::class);
    }
}