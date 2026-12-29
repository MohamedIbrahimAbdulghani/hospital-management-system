@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('sections.view_all_sections') }}
@stop
@section('css')

@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="my-auto mb-0 content-title">{{ trans('sections.title_sections') }}</h4>
            <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('sections.view_all_sections') }}</span>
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
                            <div class="d-flex my-xl-auto right-content">
                                <div class="pr-1 mb-3 mb-xl-0">
                                    <button type="button" class="mb-2 ml-2 btn btn-primary" data-toggle="modal" data-target="#addSection">
                                        <i class="ml-1 mdi mdi-plus"></i> {{ trans('sections.add_section') }}
                                    </button>
                                </div>
                            </div>
							<div class="table-responsive">
								<table class="table text-md-nowrap" id="example1">
									<thead>
										<tr>
											<th class="wd-15p border-bottom-0">#</th>
											<th class="wd-15p border-bottom-0">{{ trans('sections.name_sections') }}</th>
											<th class="wd-15p border-bottom-0">{{ trans('sections.description_sections') }}</th>
											<th class="wd-20p border-bottom-0">{{ trans('sections.created_at') }}</th>
											<th class="wd-15p border-bottom-0">{{ trans('sections.Processes') }}</th>
										</tr>
									</thead>
									<tbody>
                                    <?php $x=1; ?>
                                    @foreach($sections as $section)
                                        <tr>
                                            <td><?php echo $x++; ?></td>
                                            <td><a href="{{ route('admin.sections.show', $section->id) }}">{{ $section->name }}</a></td>
                                            <td>{{ Str::limit($section->description, 42) }}</td>  {{-- This function to use limit of show char in desgin --}}
                                            <td>{{$section->created_at->diffForHumans()}}</td>
                                            <td>
                                                <a class="modal-effect btn btn-sm btn-info" data-effect="effect-scale" data-toggle="modal" href="#editSection{{ $section->id }}"><i class="fa fa-edit"></i></a>
                                                <a class="modal-effect btn btn-sm btn-danger" data-effect="effect-scale" data-toggle="modal" href="#deleteSection{{ $section->id }}"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                            @include('Dashboard.Admin.Sections.edit')
                                            @include('Dashboard.Admin.Sections.delete')
                                        @endforeach
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
					<!--/div-->
				</div>
        @include('Dashboard.Admin.Sections.add')
				<!-- /row -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')


@endsection
