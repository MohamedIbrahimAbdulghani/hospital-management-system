<!-- Modal: إضافة موظف أشعة -->
<div class="modal fade" id="add_ray_employee" tabindex="-1" role="dialog" aria-labelledby="addRayEmployeeLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRayEmployeeLabel">{{ __('invoices.add_ray_employee') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.ray_employees.store') }}" method="POST" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="ray_emp_name">{{ __('patients.name') }}</label>
                        <input type="text" class="form-control" id="ray_emp_name" name="name" value="{{ old('name') }}" >
                    </div>
                    <div class="form-group">
                        <label for="ray_emp_email">{{ __('doctors.email') }}</label>
                        <input type="email" class="form-control" id="ray_emp_email" name="email" value="{{ old('email') }}" >
                    </div>
                    <div class="form-group">
                        <label for="ray_emp_password">{{ __('doctors.password') }}</label>
                        <input type="password" class="form-control" id="ray_emp_password" name="password" autocomplete="new-password" >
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
