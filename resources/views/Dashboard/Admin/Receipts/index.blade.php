@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('receipts.page_title') }}
@stop
@section('css')
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ trans('receipts.accounts') }}</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('receipts.page_title') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    @include('Dashboard.messages_alert')

    <!-- row opened -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="pb-0 card-header">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.receipts.create') }}" class="btn btn-primary" role="button">{{ trans('receipts.add_new') }}</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-md-nowrap" id="example1">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ trans('receipts.patient_name') }}</th>
                                <th>{{ trans('receipts.amount') }}</th>
                                <th>{{ trans('receipts.description') }}</th>
                                <th>{{ trans('receipts.created_at') }}</th>
                                <th>{{ trans('receipts.actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($receipts as $receipt)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    {{-- Fallback when the patient is missing --}}
                                    <td>{{ $receipt->patients?->name ?? trans('receipts.unknown_patient') }}</td>
                                    <td>{{ number_format($receipt->amount, 2) }}</td>
                                    <td>{{ \Str::limit($receipt->description, 50) }}</td>
                                    <td>{{ $receipt->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('admin.receipts.edit', $receipt->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                        <a class="btn btn-sm btn-danger" data-toggle="modal" href="#delete{{ $receipt->id }}"><i class="las la-trash"></i></a>
                                        <a href="{{ route('admin.receipts.show', $receipt->id) }}" class="btn btn-sm btn-success"><i class="fas fa-print"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div><!-- bd -->
            </div><!-- bd -->
        </div>
    </div>
    <!-- /row -->

    {{-- Popups stay outside the table so DataTables never touches them --}}
    @foreach($receipts as $receipt)
        @include('Dashboard.Admin.Receipts.delete')
    @endforeach
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
@endsection
