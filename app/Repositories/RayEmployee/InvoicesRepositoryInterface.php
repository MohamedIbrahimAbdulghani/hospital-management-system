<?php

namespace App\Repositories\RayEmployee;

interface InvoicesRepositoryInterface
{
    public function index();

    public function completedInvoices();

    public function edit($id);

    public function update($request, $id);
}
