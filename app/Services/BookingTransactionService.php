<?php

namespace App\Services;

use App\Models\BookingTransaction;
use App\Repositories\DoctorRepository;
use App\Repositories\BookingTransactionRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class BookingTransactionService 
{
    // Define methods for business logic here
    private $bookingTransactionRepository;
    private $doctorRepository;

    public function __construct
    (
        BookingTransactionRepository $bookingTransactionRepository,
        DoctorRepository $doctorRepository
    )
    {
        $this->bookingTransactionRepository = $bookingTransactionRepository;
        $this->doctorRepository = $doctorRepository;
    }

    //Manager services
    public function getAll()
    {
        return $this->bookingTransactionRepository->getAll();
    }

    public function getByIdForManager(int $id)
    {
        return $this->bookingTransactionRepository->getByIdForManager($id);
    }

    public function updateStatus(int $id, string $status)
    {
        if (!in_array($status, ['approved', 'rejected'])) {
            throw ValidationException::withMessages([
                'status' => ['Invalid status value.']
            ]);
        }

        return $this->bookingTransactionRepository->update($id, $status);
    }


    //User services
    public function getAllForUser(int $userId)
    {
        return $this->bookingTransactionRepository->getAllForUser($userId);
    }

    public function getById(int $id, int $userId)
    {
        return $this->bookingTransactionRepository->getByIdForUser($id, $userId);
    }

    public function create(array $data)
    {
        $data['user_id'] = auth()->id();

        if ($this->bookingTransactionRepository->isTimeSlotTakenForDoctor(
            $data['doctor_id'],
            $data['started_at'],
            $data['time_at']
        )) {
            throw ValidationException::withMessages([
                'time_at' => ['Tanggal dan waktu yang dipilih sudah terpesan untuk dokter ini. Silakan pilih waktu lain.']
            ]);
        }

        $doctor = $this->doctorRepository->getById($data['doctor_id'], ['*']);

        $price = $doctor->specialist->price;
        $tax = (int) round($price * 0.11);
        $grand = $price + $tax;

        $data['sub_total'] = $price;
        $data['tax'] = $tax;
        $data['grand_total'] = $grand;

        $data['status'] = 'waiting';

        if (isset($data['proof']) && $data['proof'] instanceof UploadedFile) {
            $data['proof'] = $this->uploadProof($data['proof']);
        }

        return $this->bookingTransactionRepository->create($data);
    }

    private function uploadProof(UploadedFile $file)
    {
        return $file->store('proofs', 'public');
    }
}