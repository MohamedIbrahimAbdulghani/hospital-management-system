<!-- Modal -->
<div class="modal fade" id="edit{{ $service->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{trans('services.edit_service')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.services.update', 'test') }}" method="post">
                {{ method_field('patch') }}
                @csrf
                <div class="modal-body">
                    <label for="name{{ $service->id }}">{{ trans('services.name') }}</label>
                    <input type="text" name="name" id="name{{ $service->id }}" value="{{ $service->name }}" class="form-control"><br>

                    <input type="hidden" name="id" value="{{$service->id}}" class="form-control">

                    <label for="price{{ $service->id }}">{{ trans('services.price') }}</label>
                    <input type="number" step="0.01" name="price" id="price{{ $service->id }}" value="{{ $service->price }}" class="form-control"><br>

                    <label for="description{{ $service->id }}">{{ trans('services.description') }}</label>
                    <textarea class="form-control" name="description" id="description{{ $service->id }}" rows="5">{{ $service->description }}</textarea><br>

                    <div class="form-group">
                        <label for="status{{ $service->id }}">{{ trans('services.status') }}</label>
                        <select class="form-control" id="status{{ $service->id }}" name="status" required>
                            <option value="1" {{ $service->status == 1 ? 'selected' : '' }}>{{ trans('services.active') }}</option>
                            <option value="0" {{ $service->status == 0 ? 'selected' : '' }}>{{ trans('services.inactive') }}</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('services.close')}}</button>
                    <button type="submit" class="btn btn-primary">{{trans('services.submit')}}</button>
                </div>
            </form>
        </div>
    </div>
</div>
