@extends('Dashboard.layouts.master')

@section('title')
    {{ __('invoices.view_ray') }} - {{ $ray->patient?->name }}
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ __('invoices.radiology') }}</h4>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ $ray->patient?->name }}</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <a href="{{ route('doctor.diagnostics.show', $ray->patient_id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-right ml-1"></i> {{ __('invoices.back') }}
            </a>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4 mb-2">
                            <strong>{{ __('invoices.patient_name') }}:</strong>
                            <span>{{ $ray->patient?->name }}</span>
                        </div>
                        <div class="col-md-4 mb-2">
                            <strong>{{ __('invoices.doctor_name') }}:</strong>
                            <span>{{ $ray->doctor?->name }}</span>
                        </div>
                        <div class="col-md-4 mb-2">
                            <strong>{{ __('invoices.ray_employee_name') }}:</strong>
                            <span>{{ $ray->employee?->name ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">{{ __('invoices.ray_employee_notes') }}</label>
                        <textarea class="form-control" rows="4" readonly>{{ $ray->description_employee }}</textarea>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold">{{ __('invoices.ray_photos') }}</label>
                        @if ($ray->images->isNotEmpty())
                            <div class="row">
                                @foreach ($ray->images as $image)
                                    @php($imageUrl = URL::asset('Dashboard/image/Rays/' . $image->file_name))
                                    <div class="col-md-3 mb-3">
                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="ray-image"
                                            class="img-thumbnail ray-preview-img"
                                            data-image-url="{{ $imageUrl }}"
                                            data-image-name="{{ $image->file_name }}"
                                            style="height: 180px; width: 100%; object-fit: cover; cursor: pointer;"
                                        >
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info mb-0">{{ __('patients.no_data') }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: عرض وتحميل صورة الأشعة -->
    <div class="modal fade" id="rayImageModal" tabindex="-1" role="dialog" aria-labelledby="rayImageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rayImageModalLabel">{{ __('invoices.ray_photos') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalRayImage" src="" alt="ray-image" class="img-fluid rounded" style="max-height: 70vh;">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('invoices.close') }}</button>
                    <a id="modalRayDownload" href="#" download class="btn btn-primary">
                        <i class="fas fa-download ml-1"></i> {{ __('invoices.download') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(function () {
            $('.ray-preview-img').on('click', function () {
                var url = $(this).data('image-url');
                var name = $(this).data('image-name');

                $('#modalRayImage').attr('src', url);
                $('#modalRayDownload').attr('href', url).attr('download', name);
                $('#rayImageModal').modal('show');
            });
        });
    </script>
@endsection
