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

class DeleteController extends Controller
{
    public function doctorDelete($id)
    {
        Doctor::destroy($id);

        return response()->json([
            'message' => 'Doctor deleted successfully'
        ]);
    }

     public function patientDelete($id)
    {
        Patient::destroy($id);

        return response()->json([
            'message' => 'Patient deleted successfully'
        ]);
    }
     public function staffDelete($id)
    {
        Staff::destroy($id);

        return response()->json([
            'message' => 'Staff deleted successfully'
        ]);
    }
     public function billingDelete($id)
    {
        Billing::destroy($id);

        return response()->json([
            'message' => 'Billing deleted successfully'
        ]);
    }
     public function appointmentDelete($id)
    {
        Appointment::destroy($id);

        return response()->json([
            'message' => 'Appointment deleted successfully'
        ]);
    }
     public function treatmentDelete($id)
    {
        Treatment::destroy($id);

        return response()->json([
            'message' => 'Treatment deleted successfully'
        ]);
    }
     public function treatmentcategoriesDelete($id)
    {
        Treatment_categories::destroy($id);

        return response()->json([
            'message' => 'Category deleted successfully'
        ]);
    }
}
