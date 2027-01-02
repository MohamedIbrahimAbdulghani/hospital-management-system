@extends('Dashboard.layouts.master')

@section('title')
    {{ __('invoices.ray_examinations') }}
@endsection

@section('css')
    <link href="{{ URL::asset('Dashboard/plugins/notify/css/notifIt.css') }}" rel="stylesheet" />
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ __('main-sidebar.radiology') }}</h4>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ __('main-sidebar.ray_examinations_list') }}</span>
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
                    <h4 class="card-title mg-b-0">{{ __('invoices.ray_examinations') }}</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-center text-md-nowrap" id="example1">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('invoices.date') }}</th>
                                    <th>{{ __('invoices.patient_name') }}</th>
                                    <th>{{ __('invoices.doctor_name') }}</th>
                                    <th>{{ __('invoices.ray_description') }}</th>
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
                                    </tr>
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
@endsection

@section('js')
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>
@endsection
