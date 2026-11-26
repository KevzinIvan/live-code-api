<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Billing;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Staff;
use App\Models\Treatment_categories;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UpdateController extends Controller
{
    public function doctorUpdate(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->all());

        return response()->json(['data' => $doctor], 200);
    }
    public function patientUpdate(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);
        $patient->update($request->all());

        return response()->json(['data' => $patient], 200);
    }
    public function billingUpdate(Request $request, $id)
    {
        $billing = Billing::findOrFail($id);
        $billing->update($request->all());

        return response()->json(['data' => $billing], 200);
    }
    public function appointmentUpdate(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update($request->all());

        return response()->json(['data' => $appointment], 200);
    }
    public function staffUpdate(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);
        $staff->update($request->all());

        return response()->json(['data' => $staff], 200);
    }
    public function treatmentUpdate(Request $request, $id)
    {
        $treatment = Treatment::findOrFail($id);
        $treatment->update($request->all());

        return response()->json(['data' => $treatment], 200);
    }
    public function TreatmentcategoriesUpdate(Request $request, $id)
    {
        $treatment_categories = Treatment_categories::findOrFail($id);
        $treatment_categories->update($request->all());

        return response()->json(['data' => $treatment_categories], 200);
    }
}
