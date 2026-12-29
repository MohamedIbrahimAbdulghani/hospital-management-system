@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('payments.page_title') }}
@stop
@section('css')
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ trans('payments.accounts') }}</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('payments.page_title') }}</span>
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
                        <a href="{{ route('admin.payments.create') }}" class="btn btn-primary" role="button">{{ trans('payments.add_new') }}</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-md-nowrap" id="example1">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ trans('payments.patient_name') }}</th>
                                <th>{{ trans('payments.amount') }}</th>
                                <th>{{ trans('payments.description') }}</th>
                                <th>{{ trans('payments.created_at') }}</th>
                                <th>{{ trans('payments.actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($payments as $payment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $payment->patients?->name ?? trans('payments.unknown_patient') }}</td>
                                    <td>{{ number_format($payment->amount, 2) }}</td>
                                    <td>{{ \Str::limit($payment->description, 50) }}</td>
                                    <td>{{ $payment->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('admin.payments.edit', $payment->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                        <a class="btn btn-sm btn-danger" data-toggle="modal" href="#delete{{ $payment->id }}"><i class="las la-trash"></i></a>
                                        <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-sm btn-success"><i class="fas fa-print"></i></a>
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
    @foreach($payments as $payment)
        @include('Dashboard.Admin.Payments.delete')
    @endforeach
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
@endsection
