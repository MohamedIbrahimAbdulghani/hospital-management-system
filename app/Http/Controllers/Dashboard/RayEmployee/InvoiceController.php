<?php

namespace App\Http\Controllers\Dashboard\RayEmployee;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateRayEmployeeInvoiceRequest;
use App\Repositories\RayEmployee\InvoicesRepositoryInterface;

class InvoiceController extends Controller
{
    private $invoicesRepository;

    public function __construct(InvoicesRepositoryInterface $invoicesRepository)
    {
        $this->invoicesRepository = $invoicesRepository;
    }

    public function index()
    {
        return $this->invoicesRepository->index();
    }

    public function completedInvoices()
    {
        return $this->invoicesRepository->completedInvoices();
    }

    public function edit(string $id)
    {
        return $this->invoicesRepository->edit($id);
    }

    public function update(UpdateRayEmployeeInvoiceRequest $request, string $id)
    {
        return $this->invoicesRepository->update($request, $id);
    }
}
