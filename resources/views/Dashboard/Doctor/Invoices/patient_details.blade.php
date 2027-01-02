@extends('Dashboard.layouts.master')

@section('title')
    {{ __('invoices.patient_record') }} - {{ $patient->name }}
@endsection

@section('css')
    <link href="{{ URL::asset('Dashboard/plugins/notify/css/notifIt.css') }}" rel="stylesheet" />
    <style>
        .vtimeline .timeline-wrapper .timeline-badge {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .vtimeline .timeline-wrapper .timeline-badge i {
            line-height: 1;
            margin: 0;
        }
    </style>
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
    @include('Dashboard.messages_alert')

    {{-- بطاقة البيانات الطبية المختصرة للمريض --}}
    <div class="row row-sm mb-3">
        <div class="col-lg-12">
            <div class="card custom-card mb-0">
                <div class="card-body py-3">
                    <div class="row text-center">
                        <div class="col-md-2 col-6 mb-2 mb-md-0 border-left">
                            <small class="text-muted d-block">{{ __('patients.age') }}</small>
                            <strong>{{ $patient->age ?? '-' }}</strong>
                        </div>
                        <div class="col-md-2 col-6 mb-2 mb-md-0 border-left">
                            <small class="text-muted d-block">{{ __('patients.gender') }}</small>
                            <strong>{{ $patient->gender ? __('patients.' . $patient->gender) : '-' }}</strong>
                        </div>
                        <div class="col-md-2 col-6 mb-2 mb-md-0 border-left">
                            <small class="text-muted d-block">{{ __('patients.blood_type') }}</small>
                            <span class="badge badge-danger">{{ $patient->blood_type ?? '-' }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2 mb-md-0 border-left">
                            <small class="text-muted d-block">{{ __('patients.allergies') }}</small>
                            <strong class="{{ $patient->allergies ? 'text-danger' : 'text-muted' }}">{{ $patient->allergies ?: '-' }}</strong>
                        </div>
                        <div class="col-md-3 col-12">
                            <small class="text-muted d-block">{{ __('patients.chronic_diseases') }}</small>
                            <strong class="{{ $patient->chronic_diseases ? 'text-warning' : 'text-muted' }}">{{ $patient->chronic_diseases ?: '-' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="panel panel-primary tabs-style-2">
                        <div class="tab-menu-heading">
                            <div class="tabs-menu1">
                                <ul class="nav panel-tabs main-nav-line">
                                    <li>
                                        <a href="#tab_record" class="nav-link active" data-toggle="tab">
                                            <i class="fas fa-notes-medical ml-1"></i> {{ __('invoices.patient_record') }}
                                            <span class="badge badge-pill badge-light mr-1">{{ $patient_records->count() }}</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#tab_radiology" class="nav-link" data-toggle="tab">
                                            <i class="fas fa-x-ray ml-1"></i> {{ __('invoices.radiology') }}
                                            <span class="badge badge-pill badge-info mr-1">{{ $patient_rays->count() }}</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#tab_laboratory" class="nav-link" data-toggle="tab">
                                            <i class="fas fa-flask ml-1"></i> {{ __('invoices.laboratory') }}
                                            <span class="badge badge-pill badge-warning mr-1">{{ $patient_laboratories->count() }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="panel-body tabs-menu-body main-content-body-right border-top mt-3 pt-4">
                            <div class="tab-content">
                                {{-- Tab 1: سجل المريض (Timeline) --}}
                                <div class="tab-pane active" id="tab_record">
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

                                {{-- Tab 2: الأشعة --}}
                                <div class="tab-pane" id="tab_radiology">
                                    <div class="table-responsive">
                                        <table class="table text-center table-hover text-md-nowrap">
                                            <thead>
                                                <tr class="table-secondary">
                                                    <th>#</th>
                                                    <th>{{ __('invoices.ray_description') }}</th>
                                                    <th>{{ __('invoices.doctor_name') }}</th>
                                                    <th>{{ __('invoices.date') }}</th>
                                                    <th>{{ __('invoices.invoice_status') }}</th>
                                                    <th>{{ __('invoices.actions') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($patient_rays as $ray)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $ray->description }}</td>
                                                        <td>{{ $ray->doctor?->name }}</td>
                                                        <td>{{ $ray->created_at?->format('Y-m-d') }}</td>
                                                        <td>
                                                            @if ($ray->case == 0)
                                                                <span class="badge badge-danger">{{ __('invoices.status_pending') }}</span>
                                                            @else
                                                                <span class="badge badge-success">{{ __('invoices.status_completed') }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($ray->case == 1)
                                                                <a href="{{ route('doctor.rays.show', $ray->id) }}" class="btn btn-sm btn-success" title="{{ __('invoices.view_ray') }}">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif
                                                            @if ($currentDoctor && $ray->doctor_id === $currentDoctor->id)
                                                                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#edit_ray{{ $ray->id }}">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#delete_ray{{ $ray->id }}">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @elseif ($ray->case != 1)
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @if ($currentDoctor && $ray->doctor_id === $currentDoctor->id)
                                                        @include('Dashboard.Doctor.Invoices.Rays.edit_ray')
                                                        @include('Dashboard.Doctor.Invoices.Rays.delete_ray')
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-muted">{{ __('patients.no_data') }}</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- Tab 3: المختبر --}}
                                <div class="tab-pane" id="tab_laboratory">
                                    <div class="table-responsive">
                                        <table class="table text-center table-hover text-md-nowrap">
                                            <thead>
                                                <tr class="table-secondary">
                                                    <th>#</th>
                                                    <th>{{ __('invoices.lab_description') }}</th>
                                                    <th>{{ __('invoices.doctor_name') }}</th>
                                                    <th>{{ __('invoices.date') }}</th>
                                                    <th>{{ __('invoices.actions') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($patient_laboratories as $laboratory)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $laboratory->description }}</td>
                                                        <td>{{ $laboratory->doctor?->name }}</td>
                                                        <td>{{ $laboratory->created_at?->format('Y-m-d') }}</td>
                                                        <td>
                                                            @if ($currentDoctor && $laboratory->doctor_id === $currentDoctor->id)
                                                                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#edit_laboratory{{ $laboratory->id }}">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#delete_laboratory{{ $laboratory->id }}">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @if ($currentDoctor && $laboratory->doctor_id === $currentDoctor->id)
                                                        @include('Dashboard.Doctor.Invoices.Laboratories.edit_laboratory')
                                                        @include('Dashboard.Doctor.Invoices.Laboratories.delete_laboratory')
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-muted">{{ __('patients.no_data') }}</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>
    <script>
        $(function () {
            var storageKey = 'patient_details_active_tab_{{ $patient->id }}';
            var savedTab = localStorage.getItem(storageKey);

            if (savedTab && $('a[data-toggle="tab"][href="' + savedTab + '"]').length) {
                $('a[data-toggle="tab"][href="' + savedTab + '"]').tab('show');
            }

            $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                localStorage.setItem(storageKey, $(e.target).attr('href'));
            });
        });
    </script>
@endsection
