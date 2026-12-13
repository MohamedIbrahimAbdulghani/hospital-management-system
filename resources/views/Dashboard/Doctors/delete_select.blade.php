<!-- Modal -->
<div class="modal fade" id="delete_select" tabindex="-1" role="dialog"
    aria-labelledby="deleteSelectLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteSelectLabel">
                    {{ trans('doctors.delete_all_selected') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.doctors.destroy', 'test') }}" method="post">
                {{ method_field('delete') }}
                {{ csrf_field() }}
                <div class="modal-body">
                    <h5>{{ trans('doctors.Warning') }}</h5>
                    <input type="hidden" name="page_id" value="2">
                    <input type="hidden" id="deleted_select_id" name="delete_select_id" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('doctors.Close') }}</button>
                    <button type="submit" class="btn btn-danger">{{ trans('doctors.submit') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
