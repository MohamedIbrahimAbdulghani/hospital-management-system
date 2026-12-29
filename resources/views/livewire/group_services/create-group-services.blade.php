<div class="gs-page">
    <style>
        .gs-page .card { border-radius: 10px; }
        .gs-page label { font-weight: 700; }
        .gs-page .gs-table th, .gs-page .gs-table td { vertical-align: middle; }
        .gs-page .gs-table thead th { background: #f4f6fb; border-bottom: 0; white-space: nowrap; }
        .gs-page .gs-qty { width: 130px; text-align: center; }
        .gs-page .gs-actions { width: 180px; text-align: center; white-space: nowrap; }
        .gs-page .gs-line { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed #e1e5ef; }
        .gs-page .gs-line .form-control { width: 120px; text-align: center; }
        .gs-page .gs-total { display: flex; align-items: center; justify-content: space-between; margin: 16px 0; padding: 14px 16px; background: #eef4ff; border-radius: 8px; font-size: 17px; font-weight: 700; color: #0162e8; }
    </style>

    {{-- الرسالة: فوق زرار الإضافة ومعاها زرار X --}}
    @if ($alertText)
        <div class="alert alert-{{ $alertType }} d-flex justify-content-between align-items-center"
            wire:key="group-alert">
            <span>{{ $alertText }}</span>
            <button type="button" class="close" wire:click="closeAlert">&times;</button>
        </div>
    @endif

    @if($show_table)
        @include('Dashboard.Admin.Services.Group_Services.index')
    @else
        <form wire:submit.prevent="saveGroup" autocomplete="off">
            @csrf
            <div class="row">
                <div class="col-xl-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label>{{ trans('group_service.group_name') }}</label>
                                <input wire:model="name_group" type="text" name="name_group" class="form-control" required>
                            </div>
                            <div class="mb-0 form-group">
                                <label>{{ trans('group_service.notes') }}</label>
                                <textarea wire:model="notes" name="notes" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header d-flex justify-content-end">
                            <button class="btn btn-primary" wire:click.prevent="addService">+ {{ trans('group_service.add_service') }}</button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table mb-0 table-bordered table-hover gs-table">
                                    <thead>
                                        <tr>
                                            <th>{{ trans('group_service.service_name') }}</th>
                                            <th class="gs-qty">{{ trans('group_service.quantity') }}</th>
                                            <th class="gs-actions">{{ trans('group_service.Processes') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($GroupsItems as $index => $groupItem)
                                            <tr>
                                                <td>
                                                    @if($groupItem['is_saved'])
                                                        <input type="hidden" name="GroupsItems[{{$index}}][service_id]"
                                                            wire:model.live="GroupsItems.{{$index}}.service_id"/>
                                                        @if($groupItem['service_name'] && $groupItem['service_price'])
                                                            {{ $groupItem['service_name'] }}
                                                            ({{ number_format($groupItem['service_price'], 2) }})
                                                        @endif
                                                    @else
                                                        <select name="GroupsItems[{{$index}}][service_id]"
                                                                class="form-control{{ $errors->has('GroupsItems.' . $index) ? ' is-invalid' : '' }}"
                                                                wire:model.live="GroupsItems.{{$index}}.service_id">
                                                            <option value="">{{ trans('group_service.choose_service') }}</option>
                                                            @foreach ($this->allServices as $service)
                                                                <option value="{{ $service->id }}">
                                                                    {{ $service->name }} ({{ number_format($service->price, 2) }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @if($errors->has('GroupsItems.' . $index))
                                                            <em class="invalid-feedback">
                                                                {{ $errors->first('GroupsItems.' . $index) }}
                                                            </em>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td class="gs-qty">
                                                    @if($groupItem['is_saved'])
                                                        <input type="hidden" name="GroupsItems[{{$index}}][quantity]"
                                                            wire:model="GroupsItems.{{$index}}.quantity"/>
                                                        {{ $groupItem['quantity'] }}
                                                    @else
                                                        <input type="number" name="GroupsItems[{{$index}}][quantity]"
                                                            class="form-control" wire:model="GroupsItems.{{$index}}.quantity"/>
                                                    @endif
                                                </td>
                                                <td class="gs-actions">
                                                    @if($groupItem['is_saved'])
                                                        <button class="btn btn-sm btn-primary"
                                                                wire:click.prevent="editService({{$index}})">
                                                            {{ trans('group_service.edit') }}
                                                        </button>
                                                    @elseif($groupItem['service_id'])
                                                        <button class="mr-1 btn btn-sm btn-success"
                                                                wire:click.prevent="saveService({{$index}})">
                                                            {{ trans('group_service.confirm') }}
                                                        </button>
                                                    @endif
                                                    <button class="btn btn-sm btn-danger"
                                                            wire:click.prevent="removeService({{$index}})">
                                                        {{ trans('group_service.delete') }}
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="gs-line">
                                <span>{{ trans('group_service.subtotal') }}</span>
                                <strong>{{ number_format($subtotal, 2) }}</strong>
                            </div>
                            <div class="gs-line">
                                <span>{{ trans('group_service.discount_value') }}</span>
                                <input type="number" name="discount_value" class="form-control" wire:model.live.debounce.400ms="discount_value">
                            </div>
                            <div class="gs-line">
                                <span>{{ trans('group_service.tax_rate') }} (%)</span>
                                <input type="number" name="taxes" class="form-control" min="0" max="100" wire:model.live.debounce.400ms="taxes">
                            </div>
                            <div class="gs-total">
                                <span>{{ trans('group_service.total_with_tax') }}</span>
                                <span>{{ number_format($total, 2) }}</span>
                            </div>
                            <button class="btn btn-success btn-block" type="submit" wire:loading.attr="disabled" wire:target="saveGroup">
                                <span wire:loading.remove wire:target="saveGroup">{{ trans('group_service.submit') }}</span>
                                <span wire:loading wire:target="saveGroup">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>
