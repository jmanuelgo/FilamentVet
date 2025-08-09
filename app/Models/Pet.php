<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = ['owner_id','name','species','breed','sex','birthdate','notes'];
    public function owner() { return $this->belongsTo(Owner::class); }
    public function medicalRecords() { return $this->hasMany(MedicalRecord::class); }
}
