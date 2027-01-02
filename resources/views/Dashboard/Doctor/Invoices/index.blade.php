@extends('Dashboard.layouts.master')

@section('title')
    {{ $pageTitle ?? __('invoices.invoices') }} - {{ __('doctors.dashboard.portal_title') }}
@endsection

@section('css')
    <!-- Internal Notify -->
    <link href="{{ URL::asset('Dashboard/plugins/notify/css/notifIt.css') }}" rel="stylesheet" />
    <!-- AmazeUI Datetimepicker -->
    <link href="{{ URL::asset('Dashboard/plugins/amazeui-datetimepicker/css/amazeui.datetimepicker.css') }}" rel="stylesheet" />
    <style>
        .datetimepicker { z-index: 99999 !important; }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ __('doctors.dashboard.portal_title') }}</h4>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ $pageTitle ?? __('invoices.invoices') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')

@include('Dashboard.messages_alert')

    <!-- row -->
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title mg-b-0">{{ $pageTitle ?? __('invoices.invoices') }}</h4>
                </div>
                <div class="card-body">
                    <style>
                        @media (min-width: 1200px) { .invoices-wrap { overflow: visible; } }
                        @media (max-width: 1199px) { .invoices-wrap { padding-bottom: 170px; } }
                    </style>
                    <div class="table-responsive invoices-wrap">
                        <table class="table text-center text-md-nowrap" id="example1">
                            <thead>
                                <tr class="table-secondary">
                                    <th>#</th>
                                    <th>{{ __('invoices.invoice_date') }}</th>
                                    <th>{{ __('invoices.service_name') }}</th>
                                    <th>{{ __('invoices.patient_name') }}</th>
                                    <th>{{ __('invoices.service_price') }}</th>
                                    <th>{{ __('invoices.discount_value') }}</th>
                                    <th>{{ __('invoices.tax_rate') }}</th>
                                    <th>{{ __('invoices.tax_value') }}</th>
                                    <th>{{ __('invoices.total_with_tax') }}</th>
                                    <th>{{ __('invoices.invoice_status') }}</th>
                                    @if (! empty($showReviewDate))
                                        <th>{{ __('invoices.review_date') }}</th>
                                    @endif
                                    <th>{{ __('invoices.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoices as $invoice)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $invoice->invoice_date }}</td>
                                        <td>{{ $invoice->service?->name ?? $invoice->group?->name }}</td>
                                        <td>
                                            <a href="{{ route('doctor.diagnostics.show', $invoice->patient_id) }}" class="text-primary font-weight-semibold">
                                                {{ $invoice->patient?->name }}
                                            </a>
                                        </td>
                                        <td>{{ number_format($invoice->price, 2) }}</td>
                                        <td>{{ number_format($invoice->discount_value, 2) }}</td>
                                        <td>{{ $invoice->tax_rate }}%</td>
                                        <td>{{ number_format($invoice->tax_value, 2) }}</td>
                                        <td>{{ number_format($invoice->total_with_tax, 2) }}</td>
                                        <td>
                                            @if($invoice->invoice_status == 1)
                                                <span class="badge badge-danger">{{ __('invoices.status_pending') }}</span>
                                            @elseif($invoice->invoice_status == 2)
                                                <span class="badge badge-warning">{{ __('invoices.status_review') }}</span>
                                            @else
                                                <span class="badge badge-success">{{ __('invoices.status_completed') }}</span>
                                            @endif
                                            @if ($invoice->rays_count > 0)
                                                <div>
                                                    <span class="badge badge-info mt-1">
                                                        <i class="fas fa-x-ray ml-1"></i> {{ __('invoices.radiology') }} ({{ $invoice->rays_count }})
                                                    </span>
                                                </div>
                                            @endif
                                            @if ($invoice->laboratories_count > 0)
                                                <div>
                                                    <span class="badge badge-secondary mt-1">
                                                        <i class="fas fa-flask ml-1"></i> {{ __('invoices.laboratory') }} ({{ $invoice->laboratories_count }})
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        @if (! empty($showReviewDate))
                                            <td>{{ $invoice->latestDiagnostic?->review_date ?? '-' }}</td>
                                        @endif
                                        <td>
                                            @if ($invoice->invoice_status == 3)
                                                <a href="{{ route('doctor.diagnostics.show', $invoice->patient_id) }}" class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-folder-open ml-1"></i> {{ __('invoices.patient_record') }}
                                                </a>
                                            @else
                                                <div class="dropdown">
                                                    <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-outline-primary btn-sm" data-toggle="dropdown" type="button">
                                                        {{ __('doctors.Processes') }} <i class="fas fa-caret-down mr-1"></i>
                                                    </button>
                                                    <div class="dropdown-menu tx-13">
                                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#add{{ $invoice->id }}">
                                                            <i class="text-primary fas fa-stethoscope ml-1"></i> {{ __('invoices.add_diagnosis') }}
                                                        </a>
                                                        @if ($invoice->invoice_status == 1)
                                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#add_review{{ $invoice->id }}">
                                                                <i class="text-warning far fa-file-alt ml-1"></i> {{ __('invoices.add_review') }}
                                                            </a>
                                                        @endif
                                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#xray_conversion{{ $invoice->id }}">
                                                            <i class="text-primary fas fa-x-ray ml-1"></i> {{ __('invoices.convert_to_xray') }}
                                                        </a>
                                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#laboratorie_conversion{{ $invoice->id }}">
                                                            <i class="text-warning fas fa-syringe ml-1"></i> {{ __('invoices.convert_to_lab') }}
                                                        </a>
                                                        @if ($invoice->invoice_status == 1)
                                                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete{{ $invoice->id }}">
                                                                <i class="text-danger fas fa-trash ml-1"></i> {{ __('invoices.delete_data') }}
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                    @if ($invoice->invoice_status != 3)
                                        @include('Dashboard.Doctor.Invoices.Diagnostics.add_diagnosis')
                                        @if ($invoice->invoice_status == 1)
                                            @include('Dashboard.Doctor.Invoices.Diagnostics.add_review')
                                        @endif
                                        @include('Dashboard.Doctor.Invoices.Rays.xray_conversion')
                                        @include('Dashboard.Doctor.Invoices.Laboratories.laboratorie_conversion')
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection

@section('js')
    {{-- Internal Notify Flash Js Messages --}}
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>
    {{-- AmazeUI Datetimepicker --}}
    <script src="{{ URL::asset('Dashboard/plugins/amazeui-datetimepicker/js/amazeui.datetimepicker.min.js') }}"></script>
    <script>
        $(function () {
            $('.datetimepicker-review').datetimepicker({
                format: 'yyyy-mm-dd hh:ii',
                autoclose: true,
                todayBtn: true,
                minuteStep: 5
            });
        });
    </script>
@endsection
