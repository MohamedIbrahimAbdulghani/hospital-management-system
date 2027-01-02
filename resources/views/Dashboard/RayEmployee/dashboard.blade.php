@extends('Dashboard.layouts.master')

@section('title')
    {{ __('invoices.ray_portal_title') }}
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ __('invoices.ray_portal_title') }}</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ __('doctors.dashboard.welcome') }}، {{ Auth::user()->name }}</span>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Row: Ray Employee Overview Cards -->
<div class="row row-sm">
    <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
        <div class="card overflow-hidden sales-card bg-primary-gradient shadow-sm">
            <div class="pl-3 pt-3 pr-3 pb-2 pt-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-3 tx-14 text-white font-weight-bold">{{ __('invoices.total_rays') }}</h6>
                    <i class="fas fa-x-ray text-white-50 tx-24"></i>
                </div>
                <div class="pb-0 mt-0">
                    <div class="d-flex">
                        <div>
                            <h4 class="tx-22 font-weight-bold mb-1 text-white">{{ $stats['total_rays'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
        <div class="card overflow-hidden sales-card bg-danger-gradient shadow-sm">
            <div class="pl-3 pt-3 pr-3 pb-2 pt-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-3 tx-14 text-white font-weight-bold">{{ __('invoices.pending_rays') }}</h6>
                    <i class="fas fa-hourglass-half text-white-50 tx-24"></i>
                </div>
                <div class="pb-0 mt-0">
                    <div class="d-flex">
                        <div>
                            <h4 class="tx-22 font-weight-bold mb-1 text-white">{{ $stats['pending_rays'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
        <div class="card overflow-hidden sales-card bg-success-gradient shadow-sm">
            <div class="pl-3 pt-3 pr-3 pb-2 pt-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-3 tx-14 text-white font-weight-bold">{{ __('invoices.completed_rays') }}</h6>
                    <i class="fas fa-check-circle text-white-50 tx-24"></i>
                </div>
                <div class="pb-0 mt-0">
                    <div class="d-flex">
                        <div>
                            <h4 class="tx-22 font-weight-bold mb-1 text-white">{{ $stats['completed_rays'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
