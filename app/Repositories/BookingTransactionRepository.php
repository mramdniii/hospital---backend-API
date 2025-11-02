<?php

namespace App\Repositories;

use App\Models\BookingTransaction;

class BookingTransactionRepository 
{
    // Define methods for data access and manipulation here

    //Manager Methods
    public function getAll()
    {
        return BookingTransaction::with(['doctor', 'doctor.specialist', 'doctor.hospital', 'user'])
            ->latest()
            ->paginate(10);
    }

    public function getByIdForManager(int $id)
    {
        return BookingTransaction::with(['doctor', 'doctor.specialist', 'doctor.hospital', 'user'])
            ->findOrFail($id);
    }

    public function update(int $id, string $status)
    {
        $transaction = $this->getByIdForManager($id);
        $transaction->update(['status' => $status]);
        return $transaction;
    }

    //User Methods
    public function getAllForUser(int $userId)
    {
        return BookingTransaction::where('user_id', $userId)
            ->with(['doctor', 'doctor.specialist', 'doctor.hospital'])
            ->latest()
            ->paginate(10);
    }

    public function getByIdForUser(int $id, int $userId)
    {
        return BookingTransaction::where('id', $id)
            ->where('user_id', $userId)
            ->with(['doctor', 'doctor.specialist', 'doctor.hospital'])
            ->firstOrFail();
    }

    public function create(array $data)
    {
        return BookingTransaction::create($data);
    }

    public function isTimeSlotTakenForDoctor(int $doctorId, string $date, string $time)
    {
        return BookingTransaction::where('doctor_id', $doctorId)
            ->where('started_at', $date)
            ->where('time_at', $time)
            ->exists();
    }
}