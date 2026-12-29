@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('ambulances.ambulances') }}
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ trans('ambulances.ambulance') }}</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('ambulances.ambulances') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    @include('Dashboard.messages_alert')
    <!-- row opened -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="pb-0 card-header">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.ambulances.create') }}" class="btn btn-primary">{{ trans('ambulances.add_ambulance') }}</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-md-nowrap" id="example1">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('ambulances.car_number') }}</th>
                                    <th>{{ trans('ambulances.car_model') }}</th>
                                    <th>{{ trans('ambulances.car_year_model') }}</th>
                                    <th>{{ trans('ambulances.car_type') }}</th>
                                    <th>{{ trans('ambulances.status') }}</th>
                                    <th>{{ trans('ambulances.notes') }}</th>
                                    <th>{{ trans('ambulances.processes') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ambulances as $ambulance)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $ambulance->car_number }}</td>
                                        <td>{{ $ambulance->car_model }}</td>
                                        <td>{{ $ambulance->car_year_model }}</td>
                                        <td>{{ trans('ambulances.' . $ambulance->car_type) }}</td>
                                        <td>{{ trans($ambulance->status ? 'ambulances.available' : 'ambulances.unavailable') }}</td>
                                        <td>{{ $ambulance->notes }}</td>
                                        <td>
                                            <a href="{{ route('admin.ambulances.edit', $ambulance->id) }}" class="btn btn-sm btn-success"><i class="fas fa-edit"></i></a>
                                            <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#delete{{ $ambulance->id }}"><i class="fas fa-trash"></i></button>
                                            @include('Dashboard.Admin.Ambulances.delete')
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /row -->
@endsection
