<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientDetail extends Model
{
    protected $fillable = [
        'patient_id', 'address', 'birth_date', 'bpjs_number'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}

