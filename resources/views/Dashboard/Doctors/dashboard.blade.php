@extends('Dashboard.layouts.master')

@section('title', __('بوابة الطبيب - المستشفى'))

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="my-auto mb-0 content-title">{{ __('لوحة تحكم الطبيب') }}</h4>
            <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ د. {{ Auth::user()->name }}</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="mb-3 mb-xl-0">
            <span class="btn btn-outline-success btn-sm">
                <i class="ml-1 fas fa-circle text-success"></i> {{ __('العيادة نشطة ومتاحة للحجز') }}
            </span>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Row: Doctor Overview Cards -->
<div class="row row-sm">
    <div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
        <div class="overflow-hidden shadow-sm card sales-card bg-primary-gradient">
            <div class="pt-0 pt-3 pb-2 pl-3 pr-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-3 text-white tx-14 font-weight-bold">{{ __('مواعيد اليوم') }}</h6>
                    <i class="fas fa-calendar-check text-white-50 tx-24"></i>
                </div>
                <div class="pb-0 mt-0">
                    <div class="d-flex">
                        <div>
                            <h4 class="mb-1 text-white tx-22 font-weight-bold">0</h4>
                            <p class="mb-0 text-white tx-12 op-7">{{ __('كشف مجدول اليوم') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
        <div class="overflow-hidden shadow-sm card sales-card bg-success-gradient">
            <div class="pt-0 pt-3 pb-2 pl-3 pr-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-3 text-white tx-14 font-weight-bold">{{ __('الكشوفات المكتملة') }}</h6>
                    <i class="fas fa-clipboard-check text-white-50 tx-24"></i>
                </div>
                <div class="pb-0 mt-0">
                    <div class="d-flex">
                        <div>
                            <h4 class="mb-1 text-white tx-22 font-weight-bold">0</h4>
                            <p class="mb-0 text-white tx-12 op-7">{{ __('تمت كتابة الروشتة والتقرير') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
        <div class="overflow-hidden shadow-sm card sales-card bg-info-gradient">
            <div class="pt-0 pt-3 pb-2 pl-3 pr-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-3 text-white tx-14 font-weight-bold">{{ __('التقييم العام') }}</h6>
                    <i class="fas fa-star text-white-50 tx-24"></i>
                </div>
                <div class="pb-0 mt-0">
                    <div class="d-flex">
                        <div>
                            <h4 class="mb-1 text-white tx-22 font-weight-bold">5.0 / 5.0</h4>
                            <p class="mb-0 text-white tx-12 op-7">{{ __('تقييم المرضى للعيادة') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-xm-12">
        <div class="overflow-hidden shadow-sm card sales-card bg-purple-gradient">
            <div class="pt-0 pt-3 pb-2 pl-3 pr-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-3 text-white tx-14 font-weight-bold">{{ __('سعر الكشف') }}</h6>
                    <i class="fas fa-money-bill-wave text-white-50 tx-24"></i>
                </div>
                <div class="pb-0 mt-0">
                    <div class="d-flex">
                        <div>
                            <h4 class="mb-1 text-white tx-22 font-weight-bold">{{ $doctor?->consultation_fee ?? 0 }} ج.م</h4>
                            <p class="mb-0 text-white tx-12 op-7">{{ $doctor?->section?->name ?? __('عام') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row: Doctor Appointments Schedule -->
<div class="row row-sm">
    <div class="col-xl-12">
        <div class="card">
            <div class="pb-0 card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mg-b-0">{{ __('جدول كشوفات اليوم') }}</h4>
                </div>
                <p class="mb-2 tx-12 text-muted">{{ __('قائمة المرضى المنتظرين في العيادة للكشف الطبي') }}</p>
            </div>
            <div class="card-body">
                <div class="py-5 text-center">
                    <i class="mb-3 fas fa-notes-medical tx-50 text-muted"></i>
                    <h5 class="text-muted">{{ __('لا توجد مواعيد مجدولة لهذا اليوم حتى الآن') }}</h5>
                    <p class="tx-13 text-muted">{{ __('سيتم إدراج أي كشف جديد يحدده الاستقبال أو يحجزه المريض هنا تلقائياً') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
