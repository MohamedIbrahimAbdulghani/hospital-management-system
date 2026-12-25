@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('services.group_services') }}
@stop
@section('css')

@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="my-auto mb-0 content-title">{{ trans('services.services') }}</h4>
            <a href="{{ route('admin.group-services.create') }}" class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{trans('services.group_services')}}</a>
        </div>
    </div>
</div>
@endsection
@section('content')
    {{-- Notify Messages --}}
        @include('Dashboard.messages_alert')
			<!-- row opened -->
			<div class="row row-sm">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <livewire:create-group-services />
                        </div>
                    </div>
                </div>
				<!-- /row -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')

@endsection
