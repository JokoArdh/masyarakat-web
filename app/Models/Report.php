<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use SoftDeletes;
    //
    protected $guarded = [];

    //relasi 1 laporan dimiliki oleh 1 resident
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function reportCategory()
    {
        return $this->belongsTo(ReportCategory::class);
    }

    //relasi status
    public function reportStatuses()
    {
        return $this->hasMany(ReportStatus::class);
    }
}
