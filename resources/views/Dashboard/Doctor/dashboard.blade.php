@extends('Dashboard.layouts.master')

@section('title', __('doctors.dashboard.page_title'))

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{ __('doctors.dashboard.portal_title') }}</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ __('doctors.dashboard.welcome') }}، {{ $doctor?->name ?? Auth::user()->name }}</span>
        </div>
    </div>
    @if ($doctor)
        <div class="d-flex my-xl-auto right-content">
            <div class="mb-3 mb-xl-0">
                <span class="btn btn-sm {{ $doctor->status ? 'btn-outline-success' : 'btn-outline-danger' }}">
                    <i class="fas fa-user-md ml-1"></i>
                    {{ $doctor->status ? __('doctors.available') : __('doctors.not_available') }}
                </span>
            </div>
        </div>
    @endif
</div>
@endsection

@section('content')
@if (! $doctor)
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="alert alert-warning shadow-sm p-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle tx-28 ml-3"></i>
                    <div>
                        <h5 class="alert-heading mb-1 font-weight-bold">{{ __('doctors.dashboard.no_profile_title') }}</h5>
                        <p class="mb-0">{{ __('doctors.dashboard.no_profile_body') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <!-- Row: Doctor Overview Cards -->
    <div class="row row-sm">
        <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
            <div class="card overflow-hidden sales-card bg-primary-gradient shadow-sm">
                <div class="pl-3 pt-3 pr-3 pb-2 pt-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-3 tx-14 text-white font-weight-bold">{{ __('doctors.doctor_name') }}</h6>
                        <i class="fas fa-user-md text-white-50 tx-24"></i>
                    </div>
                    <div class="pb-0 mt-0">
                        <div class="d-flex">
                            <div>
                                <h4 class="tx-20 font-weight-bold mb-1 text-white">{{ $doctor->name }}</h4>
                                <p class="mb-0 tx-12 text-white op-7">{{ $doctor->user?->email }}</p>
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
                        <h6 class="mb-3 tx-14 text-white font-weight-bold">{{ __('doctors.section') }}</h6>
                        <i class="fas fa-stethoscope text-white-50 tx-24"></i>
                    </div>
                    <div class="pb-0 mt-0">
                        <div class="d-flex">
                            <div>
                                <h4 class="tx-20 font-weight-bold mb-1 text-white">{{ $doctor->section?->name ?? __('doctors.dashboard.no_section') }}</h4>
                                <p class="mb-0 tx-12 text-white op-7">{{ __('doctors.dashboard.portal_title') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
            <div class="card overflow-hidden sales-card bg-info-gradient shadow-sm">
                <div class="pl-3 pt-3 pr-3 pb-2 pt-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-3 tx-14 text-white font-weight-bold">{{ __('doctors.dashboard.days_count') }}</h6>
                        <i class="fas fa-calendar-check text-white-50 tx-24"></i>
                    </div>
                    <div class="pb-0 mt-0">
                        <div class="d-flex">
                            <div>
                                <h4 class="tx-22 font-weight-bold mb-1 text-white">{{ $doctor->appointments->count() }}</h4>
                                <p class="mb-0 tx-12 text-white op-7">{{ __('doctors.dashboard.working_days') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row: Doctor Profile & Working Days -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title mg-b-0">{{ __('doctors.dashboard.profile_card') }}</h4>
                    <p class="tx-12 text-muted mb-2">{{ __('doctors.dashboard.profile_subtitle') }}</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="p-4 border rounded text-center h-100">
                                <i class="fas fa-id-badge tx-30 text-primary mb-2"></i>
                                <h6 class="font-weight-bold">{{ __('doctors.doctor_name') }}</h6>
                                <p class="tx-14 text-dark mb-0">{{ $doctor->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-4 border rounded text-center h-100">
                                <i class="fas fa-hospital tx-30 text-success mb-2"></i>
                                <h6 class="font-weight-bold">{{ __('doctors.section') }}</h6>
                                <p class="tx-14 text-dark mb-0">{{ $doctor->section?->name ?? __('doctors.dashboard.no_section') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-4 border rounded text-center h-100">
                                <i class="fas fa-calendar-alt tx-30 text-info mb-2"></i>
                                <h6 class="font-weight-bold">{{ __('doctors.dashboard.working_days') }}</h6>
                                @if ($doctor->appointments->isNotEmpty())
                                    <div class="mt-2">
                                        @foreach ($doctor->appointments as $appointment)
                                            <span class="badge badge-primary px-2 py-1 mb-1">{{ $appointment->name }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="tx-13 text-muted mb-0">{{ __('doctors.dashboard.no_working_days') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
