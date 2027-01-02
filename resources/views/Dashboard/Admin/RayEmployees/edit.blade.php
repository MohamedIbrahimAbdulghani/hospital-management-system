<!-- Modal: تعديل موظف أشعة -->
<div class="modal fade" id="edit_ray_employee{{ $ray_employee->id }}" tabindex="-1" role="dialog" aria-labelledby="editRayEmployeeLabel{{ $ray_employee->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRayEmployeeLabel{{ $ray_employee->id }}">{{ __('invoices.edit_ray_employee') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.ray_employees.update', $ray_employee->id) }}" method="POST" autocomplete="off">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_ray_emp_name{{ $ray_employee->id }}">{{ __('patients.name') }}</label>
                        <input type="text" class="form-control" id="edit_ray_emp_name{{ $ray_employee->id }}" name="name" value="{{ $ray_employee->name }}" >
                    </div>
                    <div class="form-group">
                        <label for="edit_ray_emp_email{{ $ray_employee->id }}">{{ __('doctors.email') }}</label>
                        <input type="email" class="form-control" id="edit_ray_emp_email{{ $ray_employee->id }}" name="email" value="{{ $ray_employee->email }}" >
                    </div>
                    <div class="form-group">
                        <label for="edit_ray_emp_password{{ $ray_employee->id }}">{{ __('doctors.password') }}</label>
                        <input type="password" class="form-control" id="edit_ray_emp_password{{ $ray_employee->id }}" name="password" autocomplete="new-password" placeholder="{{ __('doctors.password_hint_edit') }}">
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
