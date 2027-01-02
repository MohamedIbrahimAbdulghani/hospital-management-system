<!-- Modal: حذف موظف أشعة -->
<div class="modal fade" id="delete_ray_employee{{ $ray_employee->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteRayEmployeeLabel{{ $ray_employee->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteRayEmployeeLabel{{ $ray_employee->id }}">{{ __('invoices.delete_ray_employee') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.ray_employees.destroy', $ray_employee->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p class="mb-0">{{ __('invoices.confirm_delete_ray_employee') }} <strong>{{ $ray_employee->name }}</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('invoices.close') }}</button>
                    <button type="submit" class="btn btn-danger">{{ __('invoices.delete') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
