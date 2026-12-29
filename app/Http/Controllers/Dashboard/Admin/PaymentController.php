<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\StoreReceiptRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Repositories\Admin\Finances\PaymentRepositoryInterface;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
        private $paymentRepository;
    public function __construct(PaymentRepositoryInterface $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
    }

    public function index()
    {
        return $this->paymentRepository->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->paymentRepository->create();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentRequest $request)
    {
        return $this->paymentRepository->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->paymentRepository->show($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return $this->paymentRepository->edit($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePaymentRequest $request)
    {
        return $this->paymentRepository->update($request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->paymentRepository->destroy($id);
    }
}
