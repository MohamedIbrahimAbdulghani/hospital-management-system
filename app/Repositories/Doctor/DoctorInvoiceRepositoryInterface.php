<?php

namespace App\Repositories\Doctor;

interface DoctorInvoiceRepositoryInterface
{
    // قائمة الكشوفات (تحت الإجراء)
    public function index();

    // قائمة الكشوفات المكتملة
    public function completedInvoices();

    // قائمة المراجعات
    public function reviewInvoices();
}
