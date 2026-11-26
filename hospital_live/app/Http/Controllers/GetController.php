<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
Use App\Models\Patient;
Use App\Models\Staff;
Use App\Models\Appointment;
Use App\Models\Billing;
Use App\Models\Treatment;
Use App\Models\Treatment_categories;

class GetController extends Controller
{
    public function doctorget()
    {
        return response()->json([
            'data' => Doctor::all()
        ]);
    }

     public function patientget()
    {
        return response()->json([
            'data' => Patient::all()
        ]);
    }
     public function staffget()
    {
        return response()->json([
            'data' => Staff::all()
        ]);
    }
     public function appointmentget()
    {
        return response()->json([
            'data' => Appointment::all()
        ]);
    }
     public function billingget()
    {
        return response()->json([
            'data' => Billing::all()
        ]);
    }
     public function treatmentget()
    {
        return response()->json([
            'data' => Treatment::all()
        ]);
    }
     public function treatmentcategoriesget()
    {
        return response()->json([
            'data' => Treatment_categories::all()
        ]);
    }
}
