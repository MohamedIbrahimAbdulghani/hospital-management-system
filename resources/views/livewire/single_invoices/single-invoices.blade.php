<div>

    {{-- رسالة النجاح --}}
    @if (session('alert'))
        <div class="alert alert-{{ session('alert')['type'] }} d-flex justify-content-between align-items-center">
            <span>{{ session('alert')['message'] }}</span>
            <button type="button" class="close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    {{-- أخطاء الفورم --}}
    @if ($errors->any())
        <div class="alert alert-danger d-flex justify-content-between align-items-center" wire:key="errors">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    @if($showTable)
        @include('livewire.single_invoices.table')
    @else
        <form wire:submit.prevent="{{ $invoice_id ? 'update' : 'store' }}" autocomplete="off">
            <div class="row">
                <div class="col">
                    <label>{{ __('invoices.patient_name') }}</label>
                    <select wire:model="patient_id" class="form-control">
                        <option value="">{{ __('invoices.choose') }}</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col">
                    <label>{{ __('invoices.doctor_name') }}</label>
                    <select wire:model="doctor_id" wire:change="get_section" class="form-control">
                        <option value="">{{ __('invoices.choose') }}</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col">
                    <label>{{ __('invoices.section') }}</label>
                    <input wire:model="section_name" type="text" class="form-control" readonly>
                </div>

                <div class="col">
                    <label>{{ __('invoices.invoice_type') }}</label>
                    <select wire:model="type" class="form-control" {{ $updateMode == true ? 'disabled':'' }} >
                        <option value="">{{ __('invoices.choose') }}</option>
                        <option value="1">{{ __('invoices.cash') }}</option>
                        <option value="2">{{ __('invoices.credit') }}</option>
                    </select>
                </div>
            </div>
            <br>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mg-b-0 text-md-nowrap" style="text-align: center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('invoices.service_name') }}</th>
                                    <th>{{ __('invoices.service_price') }}</th>
                                    <th>{{ __('invoices.discount_value') }}</th>
                                    <th>{{ __('invoices.tax_rate') }}</th>
                                    <th>{{ __('invoices.tax_value') }}</th>
                                    <th>{{ __('invoices.total_with_tax') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>
                                        <select wire:model="service_id" wire:change="get_price" class="form-control">
                                            <option value="">{{ __('invoices.choose_service') }}</option>
                                            @foreach($services as $service)
                                                <option value="{{ $service->id }}">{{ $service->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input wire:model="price" type="text" class="form-control" readonly></td>
                                    <td><input wire:model.live="discount_value" type="number" step="0.01" min="0" class="form-control"></td>
                                    <td><input wire:model.live="tax_rate" type="number" step="0.01" min="0" max="100" class="form-control"></td>
                                    <td><input type="text" class="form-control" value="{{ number_format($tax_value, 2) }}" readonly></td>
                                    <td><input type="text" class="form-control" value="{{ number_format($sub_total + $tax_value, 2) }}" readonly></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-outline-success">{{ __('invoices.submit') }}</button>
            <a href="{{ url($locale . '/admin/single-invoices') }}" class="btn btn-outline-secondary">{{ __('invoices.back') }}</a>
        </form>
    @endif

    {{-- popup تأكيد الحذف --}}
    @if ($delete_id)
        <style>
            .del-overlay { position: fixed; inset: 0; z-index: 1050; display: flex; justify-content: center; align-items: flex-start; padding: 60px 16px; background: rgba(0, 0, 0, .45); }
            .del-box { width: 420px; max-width: 100%; padding: 28px 24px; text-align: center; background: #fff; border-top: 4px solid #ee335e; border-radius: 12px; box-shadow: 0 15px 40px rgba(0, 0, 0, .2); }
            .del-overlay { animation: del-fade .25s ease-out; }
            .del-box { animation: del-drop .35s ease-out; }
            @@keyframes del-fade { from { opacity: 0; } to { opacity: 1; } }
            @@keyframes del-drop { from { opacity: 0; transform: translateY(-80px); } to { opacity: 1; transform: translateY(0); } }
            .del-icon { display: flex; align-items: center; justify-content: center; width: 64px; height: 64px; margin: 0 auto 16px; font-size: 28px; color: #ee335e; background: #fdebef; border-radius: 50%; }
            .del-title { margin-bottom: 8px; font-size: 18px; font-weight: 700; color: #ee335e; }
            .del-text { margin-bottom: 4px; color: #7987a1; }
            .del-name { display: block; margin-bottom: 18px; color: #031b4e; }
            .del-actions { display: flex; justify-content: center; gap: 12px; }
            .del-actions .btn { min-width: 110px; padding: 8px 16px; }
        </style>

        <div class="del-overlay" wire:key="delete-popup" wire:click.self="$set('delete_id', null)">
            <div class="del-box" role="dialog" aria-modal="true">
                <div class="del-icon"><i class="fa fa-trash"></i></div>
                <div class="del-title">{{ __('invoices.confirm_title') }}</div>
                <p class="del-text">{{ __('invoices.confirm_delete') }}</p>
                @php($item = $single_invoices->firstWhere('id', $delete_id))
                <strong class="del-name">{{ $item?->service?->name }} - {{ $item?->patient?->name }}</strong>
                <div class="del-actions">
                    <button type="button" class="btn btn-light" wire:click="$set('delete_id', null)">{{ __('invoices.cancel') }}</button>
                    <button type="button" class="btn btn-danger" wire:click="delete" wire:loading.attr="disabled">{{ __('invoices.delete') }}</button>
                </div>
            </div>
        </div>
    @endif

</div>
