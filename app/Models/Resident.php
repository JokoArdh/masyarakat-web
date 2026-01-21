<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resident extends Model
{
    use SoftDeletes;
    //
   protected $guarded = ['id'];


    //relasi ke tabel user 1:1
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    //relasi 1 resident bisa punya banyak laporan
    public function reports(){
        return $this->hasMany(Report::class);
    }
    
}
