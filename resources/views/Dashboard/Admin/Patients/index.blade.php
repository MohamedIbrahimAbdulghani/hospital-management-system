@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('patients.patients') }}
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ trans('patients.patients') }}</h4>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('patients.patients_list') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    {{-- Notify Messages --}}
    @include('Dashboard.messages_alert')
    <!-- row opened -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="pr-1 mb-3">
                        <a href="{{ route('admin.patients.create') }}" class="mb-2 ml-2 btn btn-primary">
                            <i class="ml-1 mdi mdi-plus"></i>{{ trans('patients.add_patient') }}
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-md-nowrap" id="example1">
                            <thead>
                                <tr>
                                    <th class="border-bottom-0">#</th>
                                    <th class="border-bottom-0">{{ trans('patients.name') }}</th>
                                    <th class="border-bottom-0">{{ trans('patients.email') }}</th>
                                    <th class="border-bottom-0">{{ trans('patients.birth_date') }}</th>
                                    <th class="border-bottom-0">{{ trans('patients.phone') }}</th>
                                    <th class="border-bottom-0">{{ trans('patients.gender') }}</th>
                                    <th class="border-bottom-0">{{ trans('patients.blood_type') }}</th>
                                    <th class="border-bottom-0">{{ trans('patients.address') }}</th>
                                    <th class="border-bottom-0">{{ trans('patients.processes') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($patients as $patient)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><a href="{{ route('admin.patients.show', $patient->id) }}">{{ $patient->name ?? $patient->user->name }}</a></td>
                                        <td>{{ $patient->user->email }}</td>
                                        <td>{{ $patient->date_of_birth?->format('Y-m-d') }}</td>
                                        <td>{{ $patient->user->phone }}</td>
                                        <td>{{ $patient->gender ? trans('patients.' . $patient->gender) : '-' }}</td>
                                        <td>{{ $patient->blood_type ?? '-' }}</td>
                                        <td>{{ $patient->address ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-sm btn-info"><i class="fa fa-edit"></i></a>
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#delete{{ $patient->id }}"><i class="fa fa-trash"></i></button>
                                            <a href="{{ route('admin.patients.show', $patient->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                                        </td>
                                    </tr>
                                    @include('Dashboard.Admin.Patients.delete')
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
