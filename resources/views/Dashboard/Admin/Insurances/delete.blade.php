<!-- deleted insurance -->
<div class="modal fade" id="delete{{$insurance->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{trans('insurances.delete_insurance')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('admin.insurances.destroy','test')}}" method="post">
                    @method('DELETE')
                    @csrf
                    {{-- input hidden value => id   --}}
                    <input type="hidden" name="id" value="{{$insurance->id}}">
                    <div class="row">
                        <div class="col">
                            <p class="h5 text-danger">{{trans('insurances.delete_confirm')}}</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('insurances.close')}}</button>
                        <button class="btn btn-danger">{{trans('insurances.delete')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
