@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('ambulances.add_ambulance') }}
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <a href="{{ route('admin.ambulances.index') }}" style="color: black"><h4 class="my-auto mb-0 content-title">{{ trans('ambulances.ambulance') }}</h4></a>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('ambulances.add_ambulance') }}</span>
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
                <div class="card-body">
                    <form action="{{ route('admin.ambulances.store') }}" method="post" autocomplete="off">
                        @csrf
                        <div class="row">
                        <div class="col-md-3">
                            <label>{{ trans('ambulances.car_number') }}</label>
                            <input type="text" name="car_number" value="{{ old('car_number') }}" class="form-control @error('car_number') is-invalid @enderror">
                            @error('car_number')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label>{{ trans('ambulances.car_model') }}</label>
                            <input type="text" name="car_model" value="{{ old('car_model') }}" class="form-control @error('car_model') is-invalid @enderror">
                            @error('car_model')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label>{{ trans('ambulances.car_year_model') }}</label>
                            <input type="number" name="car_year_model" value="{{ old('car_year_model') }}" min="1990" max="{{ date('Y') + 1 }}" class="form-control @error('car_year_model') is-invalid @enderror">
                            @error('car_year_model')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label>{{ trans('ambulances.car_type') }}</label>
                            <select name="car_type" class="form-control @error('car_type') is-invalid @enderror">
                                <option value="owned" @selected(old('car_type') == 'owned')>{{ trans('ambulances.owned') }}</option>
                                <option value="rented" @selected(old('car_type') == 'rented')>{{ trans('ambulances.rented') }}</option>
                            </select>
                            @error('car_type')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col">
                                <label>{{ trans('ambulances.notes') }}</label>
                                <textarea rows="5" class="form-control @error('notes') is-invalid @enderror" name="notes">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <br>
                        <button class="btn btn-success">{{ trans('ambulances.save') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection
