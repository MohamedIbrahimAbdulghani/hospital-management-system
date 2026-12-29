@extends('Dashboard.layouts.master')

@section('title')
    {{ __('invoices.patient_record') }} - {{ $patient->name }}
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ $patient->name }}</h4>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ __('invoices.patient_record') }}</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <a href="{{ route('doctor.invoices.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-right ml-1"></i> {{ __('invoices.back') }}
            </a>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                    @if ($patient_records->isEmpty())
                        <div class="alert alert-info text-center mb-0">
                            {{ __('patients.no_data') }}
                        </div>
                    @else
                        <div class="vtimeline">
                            @foreach ($patient_records as $record)
                                <div class="timeline-wrapper {{ $loop->even ? 'timeline-inverted' : '' }} timeline-wrapper-primary">
                                    <div class="timeline-badge">
                                        <i class="far fa-check-circle"></i>
                                    </div>
                                    <div class="timeline-panel">
                                        <div class="timeline-heading">
                                            <h6 class="timeline-title">
                                                {{ $record->invoice?->service?->name ?? $record->invoice?->group?->name }}
                                            </h6>
                                        </div>
                                        <div class="timeline-body">
                                            <p>{{ $record->diagnosis }}</p>
                                            @if ($record->medicine)
                                                <p class="text-muted mb-0">
                                                    <strong>{{ __('invoices.medicines') }}:</strong> {{ $record->medicine }}
                                                </p>
                                            @endif
                                        </div>
                                        <div class="timeline-footer d-flex align-items-center flex-wrap">
                                            <i class="fas fa-user-md text-muted ml-1 mr-1"></i>
                                            <span>{{ $record->doctor?->name }}</span>
                                            <span class="{{ app()->getLocale() === 'ar' ? 'mr-auto' : 'ml-auto' }}">
                                                <i class="far fa-calendar-alt text-muted ml-1 mr-1"></i>{{ $record->date }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
