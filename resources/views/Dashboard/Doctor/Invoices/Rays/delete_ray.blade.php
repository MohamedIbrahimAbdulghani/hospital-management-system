<!-- Modal: حذف الأشعة -->
<div class="modal fade" id="delete_ray{{ $ray->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteRayLabel{{ $ray->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteRayLabel{{ $ray->id }}">{{ __('invoices.delete_ray') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('doctor.rays.destroy', $ray->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p class="mb-0">{{ __('invoices.confirm_delete_ray') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('invoices.close') }}</button>
                    <button type="submit" class="btn btn-danger">{{ __('invoices.delete') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
