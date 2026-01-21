<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportStatus extends Model
{
    use SoftDeletes;
    //
    protected $guarded = ['id'];

    //relasi ke report
    public function report(){
        return $this->belongsTo(Report::class);
    }
}
