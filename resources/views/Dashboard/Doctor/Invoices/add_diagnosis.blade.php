<!-- Modal: إضافة تشخيص -->
<div class="modal fade" id="add{{ $invoice->id }}" tabindex="-1" role="dialog" aria-labelledby="addDiagnosisLabel{{ $invoice->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDiagnosisLabel{{ $invoice->id }}">{{ __('invoices.patient_diagnosis') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('doctor.diagnostics.store') }}" method="POST" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                    <input type="hidden" name="patient_id" value="{{ $invoice->patient_id }}">
                    <input type="hidden" name="doctor_id" value="{{ $invoice->doctor_id }}">

                    <div class="form-group">
                        <label for="diagnosis{{ $invoice->id }}">{{ __('invoices.diagnosis') }}</label>
                        <textarea class="form-control" id="diagnosis{{ $invoice->id }}" name="diagnosis" rows="5" ></textarea>
                    </div>

                    <div class="form-group">
                        <label for="medicine{{ $invoice->id }}">{{ __('invoices.medicines') }}</label>
                        <textarea class="form-control" id="medicine{{ $invoice->id }}" name="medicine" rows="5" ></textarea>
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
