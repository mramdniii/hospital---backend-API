<?php

namespace App\Http\Controllers;

use App\Http\Requests\HospitalSpecialistRequest;
use App\Services\HospitalService;
use Illuminate\Http\Request;

class HospitalSpecialistController extends Controller
{
    private $hospitalService;

    public function __construct(HospitalService $hospitalService)
    {
        $this->hospitalService = $hospitalService;
    }

    public function attach(HospitalSpecialistRequest $request, int $hospitalId)
    {
        $this->hospitalService->attachSpecialists(
            $hospitalId,
            $request->validated()['specialist_id'],
        );

        return response()->json([
            'message' => 'Specialist attached successfully.'
        ]);
    }

    public function detacth(int $hospitalId, int $specialistId)
    {
        $this->hospitalService->detachSpecialists(
            $hospitalId,
            $specialistId,
        );

        return response()->json([
            'message' => 'Specialist detacth successfully.'
        ]);
    }
}
