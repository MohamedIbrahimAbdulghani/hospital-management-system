<!-- Delete ambulance -->
<div class="modal fade" id="delete{{ $ambulance->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ trans('ambulances.delete_ambulance') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.ambulances.destroy', 'test') }}" method="post">
                @method('DELETE')
                @csrf
                <input type="hidden" name="id" value="{{ $ambulance->id }}">
                <div class="modal-body">
                    <p class="h5 text-danger">{{ trans('ambulances.delete_confirm') }}</p>
                    <input type="text" class="form-control" readonly value="{{ $ambulance->car_number }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('ambulances.close') }}</button>
                    <button class="btn btn-danger">{{ trans('ambulances.delete') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
