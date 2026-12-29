<!-- Modal -->
<div class="modal fade" id="deleteDoctor{{ $doctor->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{trans('doctors.delete_doctors')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.doctors.destroy', 'test') }}" method="post">
                {{ method_field('delete') }}
                {{ csrf_field() }}
                <div class="modal-body">
                    <input type="hidden" name="id" value="{{ $doctor->id }}">
                    <input type="hidden" name="page_id" value="1">
                    @if ($doctor->image)
                        <input type="hidden" name="file_name" value="{{ $doctor->image->file_name }}">
                    @endif
                    <h5>{{trans('doctors.Warning')}}</h5>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('doctors.Close')}}</button>
                    <button type="submit" class="btn btn-danger">{{trans('doctors.submit')}}</button>
                </div>
            </form>
        </div>
    </div>
</div>
