<!-- Modal -->
<div class="modal fade" id="editDoctor{{ $doctor->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{trans('doctors.edit_doctors')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.sections.update', 'test') }}" method="post">
                {{ method_field('patch') }}
                {{ csrf_field() }}
                @csrf
                <div class="modal-body">
                    <label for="exampleInputPassword1">{{trans('doctors.doctor_name')}}</label>
                    <input type="hidden" name="id" value="{{ $doctor->id }}">
                    <input type="text" name="name" value="{{ $doctor->name }}" class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('doctors.Close')}}</button>
                    <button type="submit" class="btn btn-primary">{{trans('doctors.submit')}}</button>
                </div>
            </form>
        </div>
    </div>
</div>
