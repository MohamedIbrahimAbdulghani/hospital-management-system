@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('print.page_title') }}
@stop
@section('css')
    <style>
        @media print {
            #print_Button {
                display: none;
            }
        }
    </style>
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{ trans('print.receipt') }}</h4><span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('print.breadcrumb') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row -->
    <div class="row row-sm">
        <div class="col-md-12 col-xl-12">
            <div class=" main-content-body-invoice" id="print">
                <div class="card card-invoice">
                    <div class="card-body">
                        <div class="invoice-header">
                            <h1 class="invoice-title">{{ trans('print.receipt') }}</h1>
                            <div class="billed-from">
                                <h6>{{ trans('print.hospital') }}</h6>
                                <p>{{ trans('print.address') }}<br>
                                    {{ trans('print.phone') }}: <span dir="ltr">011111111</span><br>
                                    {{ trans('print.email') }}: Hospital@gmail.com</p>
                            </div><!-- billed-from -->
                        </div><!-- invoice-header -->
                        <div class="row mg-t-20">
                            <div class="col-md">
                                <label class="tx-gray-600">{{ trans('print.details') }}</label>
                                <p class="invoice-info-row"><span>{{ trans('print.date') }}</span> <span>{{ $receipt->date }}</span></p>
                                <p class="invoice-info-row"><span>{{ trans('print.patient') }}</span>
                                    <span>{{ $receipt->patients?->name ?? trans('print.unknown_patient') }}</span></p>
                            </div>
                        </div>
                        <div class="table-responsive mg-t-40">
                            <table class="table mb-0 border table-invoice text-md-nowrap">
                                <thead>
                                <tr>
                                    <th class="wd-20p">#</th>
                                    <th class="wd-40p">{{ trans('print.notes') }}</th>
                                    <th class="tx-center">{{ trans('print.amount') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>1</td>
                                    <td class="tx-12">{{ $receipt->description }}</td>
                                    <td class="tx-center">{{ number_format($receipt->amount, 2) }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <hr class="mg-b-40">
                        <a href="#" class="float-left mt-3 mr-2 btn btn-danger" id="print_Button" onclick="printDiv()">
                            <i class="ml-1 mdi mdi-printer"></i>{{ trans('print.print') }}
                        </a>
                    </div>
                </div>
            </div>
        </div><!-- COL-END -->
    </div>
    <!-- row closed -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    <!--Internal  Chart.bundle js -->
    <script src="{{URL::asset('Admin/assets/plugins/chart.js/Chart.bundle.min.js')}}"></script>


    <script type="text/javascript">
        function printDiv() {
            var printContents = document.getElementById('print').innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        }
    </script>
@endsection
