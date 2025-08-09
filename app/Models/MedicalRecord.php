<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = ['pet_id','date','weight','diagnosis','treatment','notes'];
    public function pet() { return $this->belongsTo(Pet::class); }
}
