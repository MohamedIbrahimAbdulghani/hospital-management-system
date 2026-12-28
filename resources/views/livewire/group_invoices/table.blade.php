@if ($print_id)
    <div wire:key="print-view">
        @include('livewire.group_invoices.print')
    </div>
@else
<div wire:key="table-view">
    <style>
        @@media (min-width: 1200px) { .invoices-wrap { overflow: visible; } }
        @@media (max-width: 1199px) { .invoices-wrap { padding-bottom: 170px; } }
    </style>

    <button class="btn btn-primary pull-right" wire:click="$set('showTable', false)" type="button">{{ __('invoices.add_invoice') }}</button>
    <br><br>

    <div class="table-responsive invoices-wrap" wire:ignore>
        <table class="table text-center text-md-nowrap" id="example1" data-page-length="50">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('invoices.group_name') }}</th>
                    <th>{{ __('invoices.patient_name') }}</th>
                    <th>{{ __('invoices.invoice_date') }}</th>
                    <th>{{ __('invoices.doctor_name') }}</th>
                    <th>{{ __('invoices.section') }}</th>
                    <th>{{ __('invoices.group_price') }}</th>
                    <th>{{ __('invoices.discount_value') }}</th>
                    <th>{{ __('invoices.tax_rate') }}</th>
                    <th>{{ __('invoices.tax_value') }}</th>
                    <th>{{ __('invoices.total_with_tax') }}</th>
                    <th>{{ __('invoices.invoice_type') }}</th>
                    <th>{{ __('invoices.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($group_invoices as $invoice)
                    <tr wire:key="invoice-{{ $invoice->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $invoice->group?->name }}</td>
                        <td>{{ $invoice->patient?->name }}</td>
                        <td>{{ $invoice->invoice_date }}</td>
                        <td>{{ $invoice->doctor?->name }}</td>
                        <td>{{ $invoice->section?->name }}</td>
                        <td>{{ number_format($invoice->price, 2) }}</td>
                        <td>{{ number_format($invoice->discount_value, 2) }}</td>
                        <td>{{ $invoice->tax_rate }}%</td>
                        <td>{{ number_format((float) $invoice->tax_value, 2) }}</td>
                        <td>{{ number_format($invoice->total_with_tax, 2) }}</td>
                        <td>{{ $invoice->type == 1 ? __('invoices.cash') : __('invoices.credit') }}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn ripple btn-outline-primary btn-sm" data-toggle="dropdown">
                                    {{ trans('doctors.Processes') }} <i class="mr-1 fas fa-caret-down"></i>
                                </button>
                                <div class="dropdown-menu tx-13">
                                    <a class="dropdown-item" href="{{ route('admin.receipts.create', ['patient_id' => $invoice->patient_id]) }}">
                                        <i class="mx-1 fa fa-money-bill-alt text-success"></i> {{ __('invoices.add_receipt') }}
                                    </a>
                                    <button type="button" class="dropdown-item" wire:click="edit({{ $invoice->id }})">
                                        <i class="mx-1 fa fa-edit text-primary"></i> {{ __('print.edit_invoice') }}
                                    </button>
                                    <button type="button" class="dropdown-item" wire:click="$set('delete_id', {{ $invoice->id }})">
                                        <i class="mx-1 fa fa-trash text-danger"></i> {{ __('print.delete_invoice') }}
                                    </button>
                                    <button type="button" class="dropdown-item" wire:click="print({{ $invoice->id }})">
                                        <i class="mx-1 fa fa-print text-secondary"></i> {{ __('print.print_invoice') }}
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
