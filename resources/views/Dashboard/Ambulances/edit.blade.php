@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('ambulances.edit_ambulance') }}
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <a href="{{ route('admin.ambulances.index') }}" style="color: black"><h4 class="my-auto mb-0 content-title">{{ trans('ambulances.ambulance') }}</h4></a>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('ambulances.edit_ambulance') }}</span>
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
                    <form action="{{ route('admin.ambulances.update', 'test') }}" method="post" autocomplete="off">
                        @method('PUT')
                        @csrf
                        <input type="hidden" name="id" value="{{ $ambulance->id }}">
                        <div class="row">
                        <div class="col-md-3">
                            <label>{{ trans('ambulances.car_number') }}</label>
                            <input type="text" name="car_number" value="{{ old('car_number', $ambulance->car_number) }}" class="form-control @error('car_number') is-invalid @enderror">
                            @error('car_number')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label>{{ trans('ambulances.car_model') }}</label>
                            <input type="text" name="car_model" value="{{ old('car_model', $ambulance->car_model) }}" class="form-control @error('car_model') is-invalid @enderror">
                            @error('car_model')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label>{{ trans('ambulances.car_year_model') }}</label>
                            <input type="number" name="car_year_model" value="{{ old('car_year_model', $ambulance->car_year_model) }}" min="1990" max="{{ date('Y') + 1 }}" class="form-control @error('car_year_model') is-invalid @enderror">
                            @error('car_year_model')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label>{{ trans('ambulances.car_type') }}</label>
                            <select name="car_type" class="form-control @error('car_type') is-invalid @enderror">
                                <option value="owned" @selected(old('car_type', $ambulance->car_type) == 'owned')>{{ trans('ambulances.owned') }}</option>
                                <option value="rented" @selected(old('car_type', $ambulance->car_type) == 'rented')>{{ trans('ambulances.rented') }}</option>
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
                                <textarea rows="5" class="form-control @error('notes') is-invalid @enderror" name="notes">{{ old('notes', $ambulance->notes) }}</textarea>
                                @error('notes')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <br>
                        <div class="d-flex align-items-center">
                            <label class="mb-0" for="status">{{ trans('ambulances.available') }}</label>
                            <input type="checkbox" name="status" id="status" value="1" class="mx-2" @checked($ambulance->status)>
                        </div>
                        <br>
                        <button class="btn btn-success">{{ trans('ambulances.save_changes') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection
