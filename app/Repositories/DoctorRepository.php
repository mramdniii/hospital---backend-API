<?php

namespace App\Repositories;

use App\Models\Doctor;


class DoctorRepository 
{
    // Define methods for data access and manipulation here
    public function getAll(array $fields)
    {
        return Doctor::select($fields)->with(['hospital', 'specialist'])->latest()->paginate(10);
    }

    public function getById(int $id, array $fields)
    {
        return Doctor::select($fields)->with(['specialist', 'hospital', 'bookingTransaction.user'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Doctor::create($data);
    }

    public function update(int $id, array $data)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update($data);

        return $doctor;
    }

    public function delete(int $id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
    }

    public function filterBySpecialistAndHospital(int $hospitalId, int $specialistId)
    {
        return Doctor::with(['hospital', 'specialist'])
            ->where('hospital_id', $hospitalId)
            ->where('specialist_id', $specialistId)
            ->get();
    }
}