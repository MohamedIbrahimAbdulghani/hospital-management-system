<button class="btn btn-primary pull-right" wire:click="$set('showTable', false)" type="button">{{ __('invoices.add_invoice') }}</button>
<br><br>

<div class="table-responsive" wire:ignore>
    <table class="table text-md-nowrap" id="example1" data-page-length="50" style="text-align: center">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('invoices.service_name') }}</th>
                <th>{{ __('invoices.patient_name') }}</th>
                <th>{{ __('invoices.invoice_date') }}</th>
                <th>{{ __('invoices.doctor_name') }}</th>
                <th>{{ __('invoices.section') }}</th>
                <th>{{ __('invoices.service_price') }}</th>
                <th>{{ __('invoices.discount_value') }}</th>
                <th>{{ __('invoices.tax_rate') }}</th>
                <th>{{ __('invoices.tax_value') }}</th>
                <th>{{ __('invoices.total_with_tax') }}</th>
                <th>{{ __('invoices.invoice_type') }}</th>
                <th>{{ __('invoices.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($single_invoices as $single_invoice)
                <tr wire:key="invoice-{{ $single_invoice->id }}">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $single_invoice->service?->name }}</td>
                    <td>{{ $single_invoice->patient?->name }}</td>
                    <td>{{ $single_invoice->invoice_date }}</td>
                    <td>{{ $single_invoice->doctor?->name }}</td>
                    <td>{{ $single_invoice->section?->name }}</td>
                    <td>{{ number_format($single_invoice->price, 2) }}</td>
                    <td>{{ number_format($single_invoice->discount_value, 2) }}</td>
                    <td>{{ $single_invoice->tax_rate }}%</td>
                    <td>{{ number_format($single_invoice->tax_value, 2) }}</td>
                    <td>{{ number_format($single_invoice->total_with_tax, 2) }}</td>
                    <td>{{ $single_invoice->type == 1 ? __('invoices.cash') : __('invoices.credit') }}</td>
                    <td>
                        <a href="{{ route('admin.receipts.create', ['patient_id' => $single_invoice->patient_id]) }}"
                           class="btn btn-success btn-sm"
                           title="{{ __('invoices.add_receipt') }}">
                            <i class="fa fa-money-bill-alt"></i>
                        </a>
                        <button type="button" class="btn btn-primary btn-sm"
                                wire:click="edit({{ $single_invoice->id }})"
                                title="{{ __('invoices.edit') }}">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm"
                                wire:click="$set('delete_id', {{ $single_invoice->id }})"
                                title="{{ __('invoices.delete') }}">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
