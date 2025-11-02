<?php

namespace App\Repositories;

use App\Models\HospitalSpecialist;

class HospitalSpecialistRepository 
{
    // Define methods for data access and manipulation here
    public function existsForHospitalAndSpecialist(int $hospitalId, int $specialistId)
    {
        return HospitalSpecialist::where('hospital_id', $hospitalId)
            ->where('specialist_id', $specialistId)
            ->exists();
    }
}