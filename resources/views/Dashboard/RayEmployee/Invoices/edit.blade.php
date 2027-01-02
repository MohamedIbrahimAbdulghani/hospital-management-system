@extends('Dashboard.layouts.master')

@section('title')
    {{ __('invoices.add_ray_diagnosis') }}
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
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ __('invoices.add_ray_diagnosis') }}</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <a href="{{ route('ray_employee.invoices.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-right ml-1"></i> {{ __('invoices.back') }}
            </a>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    @include('Dashboard.messages_alert')

    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <strong>{{ __('invoices.patient_name') }}:</strong>
                            <span>{{ $ray->patient?->name }}</span>
                        </div>
                        <div class="col-md-4">
                            <strong>{{ __('invoices.doctor_name') }}:</strong>
                            <span>{{ $ray->doctor?->name }}</span>
                        </div>
                        <div class="col-md-4">
                            <strong>{{ __('invoices.ray_description') }}:</strong>
                            <span>{{ $ray->description }}</span>
                        </div>
                    </div>

                    <form action="{{ route('ray_employee.invoices.update', $ray->id) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="description_employee">{{ __('invoices.ray_employee_notes') }}</label>
                            <textarea class="form-control" id="description_employee" name="description_employee" rows="5" required>{{ old('description_employee', $ray->description_employee) }}</textarea>
                            @error('description_employee')
                                <span class="text-danger tx-12">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="photos">{{ __('invoices.ray_photos') }}</label>
                            <input type="file" class="form-control" id="photos" name="photos[]" accept="image/*" multiple>
                            <small class="form-text text-muted">{{ __('invoices.ray_photos_hint') }}</small>
                            @error('photos.*')
                                <span class="text-danger tx-12">{{ $message }}</span>
                            @enderror
                        </div>

                        @if ($ray->images->isNotEmpty())
                            <div class="form-group">
                                <label>{{ __('invoices.ray_photos') }}</label>
                                <div class="row">
                                    @foreach ($ray->images as $image)
                                        <div class="col-md-3 mb-3">
                                            <a href="{{ URL::asset('Dashboard/image/Rays/' . $image->file_name) }}" target="_blank">
                                                <img src="{{ URL::asset('Dashboard/image/Rays/' . $image->file_name) }}" alt="ray-image" class="img-thumbnail" style="height: 150px; width: 100%; object-fit: cover;">
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check ml-1"></i> {{ __('invoices.save_data') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('Dashboard/plugins/notify/js/notifit-custom.js') }}"></script>
@endsection
