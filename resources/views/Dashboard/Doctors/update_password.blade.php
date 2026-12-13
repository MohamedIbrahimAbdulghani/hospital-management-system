<!-- Modal -->
<div class="modal fade" id="update_password{{ $doctor->id }}" tabindex="-1" role="dialog"
    aria-labelledby="updatePasswordLabel{{ $doctor->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updatePasswordLabel{{ $doctor->id }}">
                    {{ trans('doctors.update_password') }} {{ $doctor->name }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.doctors.update_password', $doctor->id) }}" method="post" autocomplete="off">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <label for="password{{ $doctor->id }}">{{ trans('doctors.new_password') }}</label>
                        <input type="password" class="form-control" id="password{{ $doctor->id }}" name="password" autocomplete="new-password">
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation{{ $doctor->id }}">{{ trans('doctors.confirm_password') }}</label>
                        <input type="password" class="form-control" id="password_confirmation{{ $doctor->id }}" name="password_confirmation" autocomplete="new-password">
                    </div>

                    <input type="hidden" name="id" value="{{ $doctor->id }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('doctors.Close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ trans('doctors.submit') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
