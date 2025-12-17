<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientDetail;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::with(['detail', 'medicalRecords'])->get();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        Patient::create($request->all());
        return redirect('/patients');
    }

    public function storeDetail(Request $request, $id)
    {
        PatientDetail::create([
            'patient_id' => $id,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'bpjs_number' => $request->bpjs_number
        ]);

        return back();
    }

    public function storeMedical(Request $request, $id)
    {
        MedicalRecord::create([
            'patient_id' => $id,
            'checkup_date' => $request->checkup_date,
            'diagnosis' => $request->diagnosis,
            'treatment' => $request->treatment
        ]);

        return back();
    }
}

