@extends('Dashboard.layouts.master')

@section('title')
    {{ ! empty($isCompleted) ? __('main-sidebar.completed_examinations') : __('main-sidebar.examinations_list') }}
@endsection

@section('css')
    <link href="{{ URL::asset('Dashboard/plugins/notify/css/notifIt.css') }}" rel="stylesheet" />
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ __('main-sidebar.ray_examinations') }}</h4>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">
                    / {{ ! empty($isCompleted) ? __('main-sidebar.completed_examinations') : __('main-sidebar.examinations_list') }}
                </span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    @include('Dashboard.messages_alert')

    <!-- row -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title mg-b-0">
                        {{ ! empty($isCompleted) ? __('main-sidebar.completed_examinations') : __('main-sidebar.examinations_list') }}
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-center text-md-nowrap" id="example1">
                            <thead>
                                <tr class="table-secondary">
                                    <th>#</th>
                                    <th>{{ __('invoices.date') }}</th>
                                    <th>{{ __('invoices.patient_name') }}</th>
                                    <th>{{ __('invoices.doctor_name') }}</th>
                                    <th>{{ __('invoices.ray_description') }}</th>
                                    <th>{{ __('invoices.invoice_status') }}</th>
                                    @if (! empty($isCompleted))
                                        <th>{{ __('invoices.ray_employee_notes') }}</th>
                                    @endif
                                    <th>{{ __('invoices.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rays as $ray)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $ray->created_at?->format('Y-m-d') }}</td>
                                        <td>{{ $ray->patient?->name }}</td>
                                        <td>{{ $ray->doctor?->name }}</td>
                                        <td>{{ $ray->description }}</td>
                                        <td>
                                            @if ($ray->case == 0)
                                                <span class="badge badge-danger">{{ __('invoices.status_pending') }}</span>
                                            @else
                                                <span class="badge badge-success">{{ __('invoices.status_completed') }}</span>
                                            @endif
                                        </td>
                                        @if (! empty($isCompleted))
                                            <td>{{ \Illuminate\Support\Str::limit($ray->description_employee, 50) }}</td>
                                        @endif
                                        <td>
                                            <a href="{{ route('ray_employee.invoices.edit', $ray->id) }}" class="btn btn-sm btn-primary" title="{{ __('invoices.add_ray_diagnosis') }}">
                                                <i class="fas fa-x-ray ml-1"></i> {{ __('invoices.add_ray_diagnosis') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ ! empty($isCompleted) ? 8 : 7 }}" class="text-muted">{{ __('patients.no_data') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>
@endsection
