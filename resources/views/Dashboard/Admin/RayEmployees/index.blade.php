@extends('Dashboard.layouts.master')

@section('title')
    {{ __('invoices.ray_employees') }}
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
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ __('main-sidebar.ray_employees_list') }}</span>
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
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add_ray_employee">
                            <i class="ml-1 mdi mdi-plus"></i> {{ __('invoices.add_ray_employee') }}
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-center text-md-nowrap" id="example1">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('patients.name') }}</th>
                                    <th>{{ __('doctors.email') }}</th>
                                    <th>{{ __('doctors.created_at') }}</th>
                                    <th>{{ __('invoices.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($ray_employees as $ray_employee)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $ray_employee->name }}</td>
                                        <td>{{ $ray_employee->email }}</td>
                                        <td>{{ $ray_employee->created_at?->diffForHumans() }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#edit_ray_employee{{ $ray_employee->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#delete_ray_employee{{ $ray_employee->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @include('Dashboard.Admin.RayEmployees.edit')
                                    @include('Dashboard.Admin.RayEmployees.delete')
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

    @include('Dashboard.Admin.RayEmployees.add')
@endsection

@section('js')
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>
@endsection
