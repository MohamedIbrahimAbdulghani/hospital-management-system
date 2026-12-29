@extends('Dashboard.layouts.master')

@section('title')
    {{ trans('patients.patient_info') }}
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <a href="{{ route('admin.patients.index') }}" class="text-dark"><h4 class="my-auto mb-0 content-title">{{ trans('patients.patients') }}</h4></a>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('patients.patient_info') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <div class="row row-sm">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="panel panel-primary tabs-style-1">

                        {{-- Tabs --}}
                        <div class="tab-menu-heading">
                            <div class="tabs-menu1">
                                <ul class="nav panel-tabs main-nav-line">
                                    <li class="nav-item"><a href="#tab1" class="nav-link active" data-toggle="tab">{{ trans('patients.patient_info') }}</a></li>
                                    <li class="nav-item"><a href="#tab2" class="nav-link" data-toggle="tab">{{ trans('patients.invoices') }}</a></li>
                                    <li class="nav-item"><a href="#tab3" class="nav-link" data-toggle="tab">{{ trans('patients.payments') }}</a></li>
                                    <li class="nav-item"><a href="#tab4" class="nav-link" data-toggle="tab">{{ trans('patients.account_statement') }}</a></li>
                                    <li class="nav-item"><a href="#tab5" class="nav-link" data-toggle="tab">{{ trans('patients.rays') }}</a></li>
                                    <li class="nav-item"><a href="#tab6" class="nav-link" data-toggle="tab">{{ trans('patients.laboratory') }}</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="border panel-body tabs-menu-body main-content-body-right border-top-0">
                            <div class="tab-content">

                                {{-- Patient Information --}}
                                <div class="tab-pane active" id="tab1">
                                    <div class="table-responsive">
                                        <table class="table text-center table-hover text-md-nowrap">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ trans('patients.name') }}</th>
                                                    <th>{{ trans('patients.phone') }}</th>
                                                    <th>{{ trans('patients.email') }}</th>
                                                    <th>{{ trans('patients.birth_date') }}</th>
                                                    <th>{{ trans('patients.gender') }}</th>
                                                    <th>{{ trans('patients.blood_type') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>{{ $patient->name }}</td>
                                                    <td>{{ $patient->user->phone }}</td>
                                                    <td>{{ $patient->user->email }}</td>
                                                    <td>{{ $patient->date_of_birth?->format('Y-m-d') }}</td>
                                                    <td>{{ $patient->gender ? trans('patients.' . $patient->gender) : '-' }}</td>
                                                    <td>{{ $patient->blood_type ?? '-' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- Invoices --}}
                                <div class="tab-pane" id="tab2">
                                    <div class="table-responsive">
                                        <table class="table text-center table-hover text-md-nowrap">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ trans('patients.service_name') }}</th>
                                                    <th>{{ trans('patients.invoice_date') }}</th>
                                                    <th>{{ trans('patients.total_with_tax') }}</th>
                                                    <th>{{ trans('patients.invoice_type') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($single_invoices as $single_invoice)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $single_invoice->service?->name ?? $single_invoice->group?->name }}</td>
                                                        <td>{{ $single_invoice->invoice_date }}</td>
                                                        <td>{{ number_format($single_invoice->total_with_tax, 2) }}</td>
                                                        <td>{{ $single_invoice->type == 1 ? trans('patients.cash') : trans('patients.deferred') }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="5">{{ trans('patients.no_data') }}</td></tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="3" class="alert alert-success">{{ trans('patients.total') }}</th>
                                                    <td class="alert alert-primary">{{ number_format($single_invoices->sum('total_with_tax'), 2) }}</td>
                                                    <td class="alert alert-primary"></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                {{-- Receipts --}}
                                <div class="tab-pane" id="tab3">
                                    <div class="table-responsive">
                                        <table class="table text-center table-hover text-md-nowrap">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ trans('patients.date_added') }}</th>
                                                    <th>{{ trans('patients.amount') }}</th>
                                                    <th>{{ trans('patients.statement') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($receipt_accounts as $receipt_account)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $receipt_account->date }}</td>
                                                        <td>{{ number_format($receipt_account->amount, 2) }}</td>
                                                        <td>{{ $receipt_account->description }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="4">{{ trans('patients.no_data') }}</td></tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="2" class="alert alert-success">{{ trans('patients.total') }}</th>
                                                    <td class="alert alert-primary">{{ number_format($receipt_accounts->sum('amount'), 2) }}</td>
                                                    <td class="alert alert-primary"></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                {{-- Account Statement --}}
                                <div class="tab-pane" id="tab4">
                                    <div class="table-responsive">
                                        <table class="table text-center table-hover text-md-nowrap">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ trans('patients.date_added') }}</th>
                                                    <th>{{ trans('patients.description') }}</th>
                                                    <th>{{ trans('patients.debit') }}</th>
                                                    <th>{{ trans('patients.credit') }}</th>
                                                    <th>{{ trans('patients.balance') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $balance = 0; @endphp
                                                @forelse ($patient_accounts as $patient_account)
                                                    @php $balance += $patient_account->debit - $patient_account->credit; @endphp
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $patient_account->date }}</td>
                                                        <td>
                                                            @if ($patient_account->invoice)
                                                                {{ $patient_account->invoice->service?->name ?? $patient_account->invoice->group?->name }}
                                                            @elseif ($patient_account->receipt_id)
                                                                {{ $patient_account->receipt_account?->description }}
                                                            @elseif ($patient_account->payment_id)
                                                                {{ $patient_account->payment_account?->description }}
                                                            @endif
                                                        </td>
                                                        <td>{{ number_format($patient_account->debit, 2) }}</td>
                                                        <td>{{ number_format($patient_account->credit, 2) }}</td>
                                                        <td>{{ number_format($balance, 2) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="6">{{ trans('patients.no_data') }}</td></tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot>
                                                @php
                                                    $debit = $patient_accounts->sum('debit');
                                                    $credit = $patient_accounts->sum('credit');
                                                    $final = round($debit - $credit, 2);
                                                @endphp
                                                <tr>
                                                    <th colspan="3" class="alert alert-success">{{ trans('patients.total') }}</th>
                                                    <td class="alert alert-primary">{{ number_format($debit, 2) }}</td>
                                                    <td class="alert alert-primary">{{ number_format($credit, 2) }}</td>
                                                    <td class="alert alert-danger">
                                                        {{ number_format(abs($final), 2) }}
                                                        {{ $final > 0 ? trans('patients.debit') : ($final < 0 ? trans('patients.credit') : trans('patients.balanced')) }}
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                {{-- Radiology --}}
                                <div class="tab-pane" id="tab5">
                                    <p class="text-center">{{ trans('patients.no_data') }}</p>
                                </div>

                                {{-- Laboratory --}}
                                <div class="tab-pane" id="tab6">
                                    <p class="text-center">{{ trans('patients.no_data') }}</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
