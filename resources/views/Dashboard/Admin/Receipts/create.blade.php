@extends('Dashboard.layouts.master')
@section('css')
    <link href="{{URL::asset('Dashboard/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
    <style>
        .rv-card { border: 0; border-radius: 14px; }
        .rv-head { display: flex; align-items: center; gap: 14px; padding: 18px 28px; border-bottom: 1px solid #e9edf6; }
        .rv-head-icon { display: flex; align-items: center; justify-content: center; width: 46px; height: 46px; font-size: 20px; color: #0162e8; background: #eaf2ff; border-radius: 10px; }
        .rv-head h5 { margin: 0; font-weight: 700; color: #031b4e; }
        .rv-head small { color: #7987a1; }
        .rv-card form { margin: 0; }
        .rv-body { padding: 24px 28px; }
        .rv-section { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; font-weight: 700; color: #0162e8; }
        .rv-section::after { content: ""; flex: 1; height: 1px; background: #e9edf6; }
        .rv-field { position: relative; }
        .rv-field > i { position: absolute; top: 16px; right: 16px; z-index: 2; color: #97a3b9; }
        .rv-field .form-control { min-height: 46px; padding-right: 44px; background: #fafbfe; border: 1px solid #e1e5ef; border-radius: 10px; }
        .rv-field textarea.form-control { min-height: 110px; }
        .rv-field .form-control:focus { border-color: #0162e8; box-shadow: 0 0 0 3px rgba(1, 98, 232, .1); }
        [dir="ltr"] .rv-field > i { right: auto; left: 16px; }
        [dir="ltr"] .rv-field .form-control { padding-right: 12px; padding-left: 44px; }
        .rv-field .select2-container { width: 100% !important; }
        .rv-field .select2-container .select2-selection--single { height: 46px; padding-right: 36px; background: #fafbfe; border: 1px solid #e1e5ef; border-radius: 10px; }
        .rv-field .select2-container .select2-selection--single .select2-selection__rendered { line-height: 44px; }
        .rv-field .select2-container .select2-selection--single .select2-selection__arrow { height: 44px; }
        .rv-foot { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 28px; background: #fafbfe; border-top: 1px solid #e9edf6; border-radius: 0 0 14px 14px; }
        .rv-foot .btn { min-width: 100px; min-height: 42px; border-radius: 8px; }
        [dir="ltr"] .rv-field .select2-container .select2-selection--single { padding-right: 0; padding-left: 36px; }
        #patient_balance { direction: ltr; text-align: right; }
        [dir="ltr"] #patient_balance { text-align: left; }
    </style>
@endsection

@section('title')
    {{ trans('receipts.create_title') }}
@stop
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <a href="{{ route('admin.receipts.index') }}" class="text-dark"><h4 class="my-auto mb-0 content-title">{{ trans('receipts.accounts') }}</h4></a><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('receipts.create_title') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')

    @include('Dashboard.Admin.Receipts.errors')
    @php
        // Patient id comes from the invoices table button
        $selected = old('patient_id', request('patient_id'));
        $patient = $patients->firstWhere('id', $selected);
        $fromInvoice = request()->filled('patient_id') && $patient;
    @endphp

    <!-- row -->
    <div class="row">
        <div class="col-12">
            <div class="card rv-card">
                <div class="rv-head">
                    <div class="rv-head-icon"><i class="fa fa-file-invoice-dollar"></i></div>
                    <div>
                        <h5>{{ trans('receipts.create_heading') }}</h5>
                        <small>{{ trans('receipts.accounts') }}</small>
                    </div>
                </div>

                <form action="{{ route('admin.receipts.store') }}" method="post" autocomplete="off" novalidate enctype="multipart/form-data">
                    @csrf

                    <div class="rv-body">
                        <div class="rv-section"><i class="fa fa-id-card"></i> {{ trans('receipts.details') }}</div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>{{ trans('receipts.patient_name') }}</label>
                                <div class="rv-field">
                                    <i class="fa fa-user"></i>
                                    @if($fromInvoice)
                                        <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                                        <input type="text" class="form-control" value="{{ $patient->name }}" readonly>
                                    @else
                                        <select name="patient_id" id="patient_id" class="form-control select2" required>
                                            <option value=""></option>
                                            @foreach($patients as $item)
                                                <option value="{{ $item->id }}" data-balance="{{ number_format($balances[$item->id] ?? 0, 2) }}" @selected($selected == $item->id)>{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4 form-group">
                                <label>{{ trans('receipts.amount') }}</label>
                                <div class="rv-field">
                                    <i class="fa fa-money-bill-alt"></i>
                                    <input class="form-control" name="amount" type="number" step="0.01" min="0" value="{{ old('amount') }}" required>
                                </div>
                            </div>

                            <div class="col-md-4 form-group">
                                <label>{{ trans('receipts.remaining_balance') }}</label>
                                <div class="rv-field">
                                    <i class="fa fa-wallet"></i>
                                    {{-- Display only, no name so it is never submitted --}}
                                    <input type="text" id="patient_balance" class="form-control" value="{{ $fromInvoice ? number_format($balances[$patient->id] ?? 0, 2) : '' }}" readonly>
                                </div>
                            </div>

                            <div class="col-12 form-group">
                                <label>{{ trans('receipts.description') }}</label>
                                <div class="rv-field">
                                    <i class="fa fa-pen"></i>
                                    <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rv-foot">
                        <a href="{{ url()->previous() }}" class="btn btn-light">{{ trans('receipts.close') }}</a>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> {{ trans('receipts.submit') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- row closed -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')

    <!--Internal  Datepicker js -->
    <script src="{{URL::asset('Dashboard/plugins/jquery-ui/ui/widgets/datepicker.js')}}"></script>
    <!--Internal  jquery.maskedinput js -->
    <script src="{{URL::asset('Dashboard/plugins/jquery.maskedinput/jquery.maskedinput.js')}}"></script>
    <!--Internal  spectrum-colorpicker js -->
    <script src="{{URL::asset('Dashboard/plugins/spectrum-colorpicker/spectrum.js')}}"></script>
    <!-- Internal Select2.min js -->
    <script src="{{URL::asset('Dashboard/plugins/select2/js/select2.min.js')}}"></script>
    <!--Internal Ion.rangeSlider.min js -->
    <script src="{{URL::asset('Dashboard/plugins/ion-rangeslider/js/ion.rangeSlider.min.js')}}"></script>
    <!--Internal  jquery-simple-datetimepicker js -->
    <script src="{{URL::asset('Dashboard/plugins/amazeui-datetimepicker/js/amazeui.datetimepicker.min.js')}}"></script>
    <!-- Ionicons js -->
    <script src="{{URL::asset('Dashboard/plugins/jquery-simple-datetimepicker/jquery.simple-dtpicker.js')}}"></script>
    <!-- Internal form-elements js -->
    <script src="{{URL::asset('Dashboard/js/form-elements.js')}}"></script>
    <script>
        // Show the selected patient's remaining balance
        $(function () {
            $('#patient_id').on('change', function () {
                $('#patient_balance').val($(this).find(':selected').data('balance') ?? '');
            }).trigger('change');
        });
    </script>
@endsection
