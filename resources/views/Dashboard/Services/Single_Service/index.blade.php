@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('services.service') }}
@stop
@section('css')
<!-- Internal Data table css -->
<link href="{{URL::asset('Dashboard/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('Dashboard/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('Dashboard/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('Dashboard/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
{{-- Internal Notify Flash Js Messages --}}
<link href="{{URL::asset('Dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="my-auto mb-0 content-title">{{ trans('services.services') }}</h4>
            <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('services.service') }}</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="pr-1 mb-3 mb-xl-0">
            <a data-effect="effect-scale" data-toggle="modal" href="#add" class="ml-2 btn btn-primary modal-effect"><i class="ml-1 mdi mdi-plus"></i>{{ trans('services.add_service') }}</a>
            <button type="button" class="btn btn-danger d-none" id="btn_delete_all">
                <i class="mdi mdi-delete"></i> {{ trans('doctors.delete_all_selected') }}
            </button>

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
							<div class="table-responsive">
								<table class="table text-md-nowrap" id="example1">
									<thead>
										<tr>
											<th class=" border-bottom-0">#</th>
											<th class=" border-bottom-0">{{ trans('services.name') }}</th>
											<th class=" border-bottom-0">{{ trans('services.price') }}</th>
											<th class=" border-bottom-0">{{ trans('services.status') }}</th>
											<th class=" border-bottom-0">{{ trans('services.notes') }}</th>
											<th class=" border-bottom-0">{{ trans('services.created_at') }}</th>
											<th class=" border-bottom-0">{{ trans('services.Processes') }}</th>
										</tr>
									</thead>
									<tbody>
                                    <?php $x=1; ?>
                                    @foreach($services as $service)
                                        <tr>
                                            <td><?php echo $x++; ?></td>
                                            <td>{{$service->name}}</td>
                                            <td>{{$service->price}}</td>
                                            <td class="text-nowrap">
                                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                    <span class="bg-{{ $service->status ? 'success' : 'danger' }}"
                                                        style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; position: relative; top: 1px;"></span>
                                                    <span style="line-height: 1;">
                                                        {{ $service->status ? trans('doctors.available') : trans('doctors.not_available') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>{{$service->description}}</td>
                                            <td>{{$service->created_at->diffForHumans()}}</td>
                                            <td>
                                                <a class="modal-effect btn btn-sm btn-info" data-effect="effect-scale" data-toggle="modal" href="#edit{{ $service->id }}"><i class="fa fa-edit"></i></a>
                                                <a class="modal-effect btn btn-sm btn-danger" data-effect="effect-scale" data-toggle="modal" href="#delete{{ $service->id }}"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>

                                        @include('Dashboard.Services.Single_Service.edit')
                                        @include('Dashboard.Services.Single_Service.delete')

                                        @endforeach
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
					<!--/div-->
                    @include('Dashboard.Services.Single_Service.add')
				</div>
				<!-- /row -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
<!-- Internal Data tables -->
<script src="{{URL::asset('Dashboard/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/dataTables.dataTables.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/responsive.dataTables.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/dataTables.bootstrap4.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/dataTables.buttons.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/jszip.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/pdfmake.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/vfs_fonts.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/buttons.html5.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/buttons.print.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/buttons.colVis.min.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/datatable/js/responsive.bootstrap4.min.js')}}"></script>
<!--Internal  Datatable js -->
<script src="{{URL::asset('Dashboard/js/table-data.js')}}"></script>
{{-- Internal Notify Flash Js Messages --}}
<script src="{{URL::asset('Dashboard/plugins/notify/js/notifIt.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/notify/js/notifit-custom.js')}}"></script>


@endsection
