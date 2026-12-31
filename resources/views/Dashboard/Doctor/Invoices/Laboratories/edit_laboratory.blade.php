<!-- Modal: تعديل طلب المختبر -->
<div class="modal fade" id="edit_laboratory{{ $laboratory->id }}" tabindex="-1" role="dialog" aria-labelledby="editLabLabel{{ $laboratory->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editLabLabel{{ $laboratory->id }}">{{ __('invoices.edit_lab') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('doctor.laboratories.update', $laboratory->id) }}" method="POST" autocomplete="off">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_lab_description{{ $laboratory->id }}">{{ __('invoices.lab_description') }}</label>
                        <textarea class="form-control" id="edit_lab_description{{ $laboratory->id }}" name="description" rows="5" >{{ $laboratory->description }}</textarea>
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
