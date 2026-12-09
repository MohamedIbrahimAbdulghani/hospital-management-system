@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('doctors.view_all_doctors') }}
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
            <h4 class="my-auto mb-0 content-title">{{ trans('doctors.title_doctors') }}</h4>
            <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('doctors.view_all_doctors') }}</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="pr-1 mb-3 mb-xl-0">
            <a href="{{ route('admin.doctors.create') }}" class="ml-2 btn btn-primary"><i class="ml-1 mdi mdi-plus"></i>{{ trans('doctors.add_doctor') }}</a>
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
											<th class=" border-bottom-0">{{ trans('doctors.doctor_name') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.image') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.email') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.section') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.phone') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.appointments') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.consultation_fee') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.status') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.created_at') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.Processes') }}</th>
										</tr>
									</thead>
									<tbody>
                                    <?php $x=1; ?>
                                    @foreach($doctors as $doctor)
                                        <tr>
                                            <td><?php echo $x++; ?></td>
                                            <td>{{$doctor->name}}</td>
                                            <td>
                                                @if($doctor->image)
                                                    <img src="{{URL::asset('Dashboard/image/doctors/'.$doctor->image->file_name)}}" alt="Doctor Image" style="width: 50px; height: 50px; border-radius: 50%;">
                                                @else
                                                    <img src="{{URL::asset('Dashboard/img/doctor_default.png')}}" alt="Doctor Image" style="width: 50px; height: 50px; border-radius: 50%;">
                                                @endif
                                            </td>
                                            <td>{{$doctor->user->email}}</td>
                                            <td>{{$doctor->section->name}}</td>
                                            <td>{{$doctor->user->phone}}</td>
                                            <td>{{$doctor->appointments}}</td>
                                            <td>{{$doctor->price}}</td>
                                            <td class="text-nowrap">
                                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                    <span class="bg-{{ $doctor->status ? 'success' : 'danger' }}"
                                                        style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; position: relative; top: 1px;"></span>
                                                    <span style="line-height: 1;">
                                                        {{ $doctor->status ? trans('doctors.available') : trans('doctors.not_available') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>{{$doctor->created_at->diffForHumans()}}</td>
                                            <td>
                                                <a class="modal-effect btn btn-sm btn-info" data-effect="effect-scale" data-toggle="modal" href="#editDoctor{{ $doctor->id }}"><i class="fa fa-edit"></i></a>
                                                <a class="modal-effect btn btn-sm btn-danger" data-effect="effect-scale" data-toggle="modal" href="#deleteDoctor{{ $doctor->id }}"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                        @include('Dashboard.Doctors.edit')
                                        @include('Dashboard.Doctors.delete')
                                        @endforeach
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
					<!--/div-->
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
