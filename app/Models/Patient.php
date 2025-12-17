<?php

namespace App\Models;

use App\Models\PatientDetail;
use App\Models\MedicalRecord;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = ['name', 'phone'];

    public function detail()
    {
        return $this->hasOne(PatientDetail::class);
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }
}


