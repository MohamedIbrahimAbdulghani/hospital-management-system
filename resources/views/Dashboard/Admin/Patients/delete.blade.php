<!-- Delete patient -->
<div class="modal fade" id="delete{{ $patient->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ trans('patients.delete_patient') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.patients.destroy', $patient->id) }}" method="post">
                @method('DELETE')
                @csrf
                <div class="modal-body">
                    <p class="h5 text-danger">{{ trans('patients.delete_confirm') }}</p>
                    <input type="text" class="form-control" readonly value="{{ $patient->name ?? $patient->user->name }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('patients.close') }}</button>
                    <button class="btn btn-danger">{{ trans('patients.delete') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
