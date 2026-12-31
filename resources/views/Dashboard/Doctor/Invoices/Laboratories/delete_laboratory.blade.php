<!-- Modal: حذف طلب المختبر -->
<div class="modal fade" id="delete_laboratory{{ $laboratory->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteLabLabel{{ $laboratory->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteLabLabel{{ $laboratory->id }}">{{ __('invoices.delete_lab') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('doctor.laboratories.destroy', $laboratory->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p class="mb-0">{{ __('invoices.confirm_delete_lab') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('invoices.close') }}</button>
                    <button type="submit" class="btn btn-danger">{{ __('invoices.delete') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
