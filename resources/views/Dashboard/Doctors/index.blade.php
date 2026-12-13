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
											<th class=" border-bottom-0">
                                                <input type="checkbox" id="select_all" name="select_all" />
                                            </th>
											<th class=" border-bottom-0">{{ trans('doctors.doctor_name') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.image') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.email') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.section') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.phone') }}</th>
											<th class=" border-bottom-0">{{ trans('doctors.appointments') }}</th>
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
                                            <td>
                                                <input type="checkbox" class="delete_select" name="delete_select" value="{{ $doctor->id }}">
                                            </td>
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
                                            <td>{{ $doctor->appointments->pluck('name')->implode(' - ') }}</td>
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
                                                <div class="dropdown">
                                                    <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-outline-primary btn-sm" data-toggle="dropdown" type="button">{{trans('doctors.Processes')}}<i class="mr-1 fas fa-caret-down"></i></button>

                                                    <div class="dropdown-menu tx-13">
                                                        <a class="dropdown-item" data-effect="effect-scale"   href="{{ route('admin.doctors.edit', $doctor->id) }}"><i style="color: #0ba360" class="text-success ti-user"></i>&nbsp;&nbsp; {{ trans('doctors.edit_data') }}</a>
                                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#update_password{{$doctor->id}}"><i class="text-primary ti-key"></i>&nbsp;&nbsp;{{ trans('doctors.change_password') }}</a>
                                                        <form action="{{ route('admin.doctors.change_status', $doctor->id) }}" method="post">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item"><i class="text-warning ti-back-right"></i>&nbsp;&nbsp; {{ trans('doctors.change_status') }}</button>
                                                        </form>
                                                        <a class="dropdown-item" data-effect="effect-scale" data-toggle="modal"  href="#deleteDoctor{{ $doctor->id }}"><i   class="text-danger ti-trash"></i>&nbsp;&nbsp;{{ trans('doctors.delete_data') }} </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @include('Dashboard.Doctors.delete')
                                        @include('Dashboard.Doctors.update_password')
                                        @endforeach
                                        @include('Dashboard.Doctors.delete_select')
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

<script>
    $(function () {
        // نظهر الزرار بس لما يكون فيه دكتور معلّم
        function refreshButton() {
            $('#btn_delete_all').toggleClass('d-none', $('.delete_select:checked').length === 0);
        }

        $('#select_all').on('click', function () {
            $('.delete_select').prop('checked', this.checked);
            refreshButton();
        });

        $(document).on('change', '.delete_select', function () {
            var all = $('.delete_select').length === $('.delete_select:checked').length;
            $('#select_all').prop('checked', all);
            refreshButton();
        });

        // لما تدوس الزرار: نجمع الأرقام ونفتح نافذة التأكيد
        $('#btn_delete_all').on('click', function () {
            var selected = [];
            $('.delete_select:checked').each(function () {
                selected.push(this.value);
            });

            if (selected.length > 0) {
                $('#deleted_select_id').val(selected.join(','));
                $('#delete_select').modal('show');
            }
        });
    });
</script>
@endsection
