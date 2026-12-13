@extends('Dashboard.layouts.master')
@section('title')
    {{ $section->name }} / {{ trans('sections.section_doctors') }}
@stop
@section('css')
<link href="{{URL::asset('Dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <a href="{{ route('admin.sections.index') }}" style="color: black"><h4 class="my-auto mb-0 content-title">{{ $section->name }}</h4></a>
            <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('sections.section_doctors') }}</span>
        </div>
    </div>
</div>
@endsection
@section('content')
    @include('Dashboard.messages_alert')
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mg-b-0 text-md-nowrap table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('doctors.doctor_name') }}</th>
                                    <th>{{ trans('doctors.email') }}</th>
                                    <th>{{ trans('doctors.phone') }}</th>
                                    <th>{{ trans('doctors.appointments') }}</th>
                                    <th>{{ trans('doctors.status') }}</th>
                                    <th>{{ trans('doctors.Processes') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($doctors as $doctor)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>{{ $doctor->name }}</td>
                                        <td>{{ $doctor->user->email }}</td>
                                        <td>{{ $doctor->user->phone }}</td>
                                        <td>{{ $doctor->appointments->pluck('name')->implode(' - ') }}</td>
                                        <td>
                                            <div class="dot-label bg-{{ $doctor->status ? 'success' : 'danger' }} ml-1"></div>
                                            {{ $doctor->status ? trans('doctors.available') : trans('doctors.not_available') }}
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-info" href="{{ route('admin.doctors.edit', $doctor->id) }}"><i class="fa fa-edit"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">{{ trans('sections.no_doctors') }}</td>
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
@endsection
@section('js')
<script src="{{URL::asset('Dashboard/plugins/notify/js/notifIt.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/notify/js/notifit-custom.js')}}"></script>
@endsection
