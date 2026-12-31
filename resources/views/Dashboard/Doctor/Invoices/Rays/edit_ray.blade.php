<!-- Modal: تعديل الأشعة -->
<div class="modal fade" id="edit_ray{{ $ray->id }}" tabindex="-1" role="dialog" aria-labelledby="editRayLabel{{ $ray->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRayLabel{{ $ray->id }}">{{ __('invoices.edit_ray') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('doctor.rays.update', $ray->id) }}" method="POST" autocomplete="off">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_ray_description{{ $ray->id }}">{{ __('invoices.ray_description') }}</label>
                        <textarea class="form-control" id="edit_ray_description{{ $ray->id }}" name="description" rows="5" required>{{ $ray->description }}</textarea>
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
