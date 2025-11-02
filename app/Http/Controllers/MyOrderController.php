<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Services\BookingTransactionService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyOrderController extends Controller
{
    private $service;

    public function __construct(BookingTransactionService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;

        $orders = $this->service->getAllForUser($userId); //cara mudah dipahami
        // $orders = $this->service->getAllForUser(auth()->id()); //cara cepat
        return response()->json(TransactionResource::collection($orders));
    }

    public function show(int $id)
    {
        try {
            $order = $this->service->getById($id, auth()->id());
            return response()->json(new TransactionResource($order));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Transaction not found.'
            ], 404);
        }
    }

    public function store(BookingTransactionRequest $request)
    {
        $transaction = $this->service->create($request->validated());

        $transaction = $this->service->getById($transaction->id, auth()->id());

        return response()->json(new TransactionResource($transaction), 201);
    }
}
