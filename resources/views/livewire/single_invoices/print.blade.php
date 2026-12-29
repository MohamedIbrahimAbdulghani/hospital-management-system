{{-- Invoice print view --}}
@php($invoice = $single_invoices->firstWhere('id', $print_id))

<style>
    @@media print {
        body * { visibility: hidden; }
        #print-area, #print-area * { visibility: visible; }
        #print-area { position: absolute; top: 0; right: 0; left: 0; }
        .no-print { display: none !important; }
    }
</style>

<div class="main-content-body-invoice" id="print-area">
    <div class="card card-invoice">
        <div class="card-body">
            <div class="invoice-header">
                <h1 class="invoice-title">{{ trans('invoices.invoice_service') }}</h1>
                <div class="billed-from">
                    <h6>{{ trans('print.hospital') }}</h6>
                    <p>{{ $settings->hospital_address }}<br>
                        {{ trans('print.phone') }}: <span dir="ltr">{{ $settings->hotline_phone }}</span><br>
                        {{ trans('print.email') }}: {{ $settings->hospital_email }}</p>
                </div><!-- billed-from -->
            </div><!-- invoice-header -->
            <div class="row mg-t-20">
                <div class="col-md">
                    <label class="tx-gray-600">{{ trans('invoices.invoice_service') }}</label>
                    <p class="invoice-info-row"><span>{{ trans('invoices.invoice_date') }}</span> <span>{{ $invoice?->invoice_date }}</span></p>
                    <p class="invoice-info-row"><span>{{ trans('invoices.patient_name') }}</span> <span>{{ $invoice?->patient?->name }}</span></p>
                    <p class="invoice-info-row"><span>{{ trans('invoices.doctor_name') }}</span> <span>{{ $invoice?->doctor?->name }}</span></p>
                    <p class="invoice-info-row"><span>{{ trans('invoices.section') }}</span> <span>{{ $invoice?->section?->name }}</span></p>
                    <p class="invoice-info-row"><span>{{ trans('invoices.invoice_type') }}</span> <span>{{ $invoice?->type == 1 ? trans('invoices.cash') : trans('invoices.credit') }}</span></p>
                </div>
            </div>
            <div class="table-responsive mg-t-40">
                <table class="table mb-0 border table-invoice text-md-nowrap">
                    <thead>
                    <tr>
                        <th class="tx-center">{{ trans('invoices.service_name') }}</th>
                        <th class="tx-center">{{ trans('invoices.service_price') }}</th>
                        <th class="tx-center">{{ trans('invoices.discount_value') }}</th>
                        <th class="tx-center">{{ trans('invoices.tax_rate') }}</th>
                        <th class="tx-center">{{ trans('invoices.tax_value') }}</th>
                        <th class="tx-center">{{ trans('invoices.total_with_tax') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="tx-center">{{ $invoice?->service?->name }}</td>
                        <td class="tx-center">{{ number_format($invoice?->price, 2) }}</td>
                        <td class="tx-center">{{ number_format($invoice?->discount_value, 2) }}</td>
                        <td class="tx-center">{{ $invoice?->tax_rate }}%</td>
                        <td class="tx-center">{{ number_format($invoice?->tax_value, 2) }}</td>
                        <td class="tx-center">{{ number_format($invoice?->total_with_tax, 2) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <hr class="mg-b-40 no-print">
            <div class="no-print">
                <button type="button" class="btn btn-danger" onclick="window.print()">
                    <i class="ml-1 mdi mdi-printer"></i> {{ __('print.print') }}
                </button>
                <a href="{{ url($locale . '/admin/single-invoices') }}" class="btn btn-outline-secondary">{{ __('invoices.back') }}</a>
            </div>
        </div>
    </div>
</div>
