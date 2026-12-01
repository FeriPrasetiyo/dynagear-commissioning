<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisualReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'commissioning_report_id',
        'application',
        'accessories',
        'merk_gearbox',
        'type_gearbox',
        'ratio',
        'serial_gearbox',
        'merk_motor',
        'type_motor',
        'power_kw',
        'serial_motor',
        'unit_image',
        'finding_title_1',
        'finding_image_1',
        'recommendation_1',
        'finding_title_2',
        'finding_image_2',
        'recommendation_2',
        'extra_findings',
        'dikerjakan_oleh_nama',
        'dikerjakan_oleh_jabatan',
        'disetujui_oleh_nama',
        'disetujui_oleh_jabatan',
    ];

    protected $casts = [
        'extra_findings' => 'array',
    ];

    public function commissioningReport()
    {
        return $this->belongsTo(CommissioningReport::class);
    }
}