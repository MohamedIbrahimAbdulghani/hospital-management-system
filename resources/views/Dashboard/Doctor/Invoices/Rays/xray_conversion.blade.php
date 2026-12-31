<!-- Modal: تحويل إلى الأشعة -->
<div class="modal fade" id="xray_conversion{{ $invoice->id }}" tabindex="-1" role="dialog" aria-labelledby="xrayConversionLabel{{ $invoice->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="xrayConversionLabel{{ $invoice->id }}">{{ __('invoices.convert_to_xray') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('doctor.rays.store') }}" method="POST" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                    <input type="hidden" name="patient_id" value="{{ $invoice->patient_id }}">
                    <input type="hidden" name="doctor_id" value="{{ $invoice->doctor_id }}">

                    <div class="form-group">
                        <label for="ray_description{{ $invoice->id }}">{{ __('invoices.ray_description') }}</label>
                        <textarea class="form-control" id="ray_description{{ $invoice->id }}" name="description" rows="5" ></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('invoices.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('invoices.save_data') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

