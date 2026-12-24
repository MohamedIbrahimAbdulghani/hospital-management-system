<?php

use App\Models\Group;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public $GroupsItems = [];
    public $discount_value = 0;
    public $taxes = 15;
    public $name_group;
    public $notes;
    public $show_table = true;
    public $update_mode = false;
    public $group_id = null;
    public $alertText = '';
    public $alertType = 'success';

    // كل الخدمات بترجماتها في استعلامين بس
    #[Computed]
    public function allServices()
    {
        return Service::with('translations')->get();
    }

    // يخزن الرسالة ولونها عشان تظهر في الصفحة
    private function notify(string $type, string $message): void
    {
        $this->alertType = $type;
        $this->alertText = $message;
    }

    // زرار X
    public function closeAlert(): void
    {
        $this->alertText = '';
    }

    public function addService()
    {
        foreach ($this->GroupsItems as $key => $groupItem) {
            if (!$groupItem['is_saved']) {
                $this->addError('GroupsItems.' . $key, trans('group_service.save_before_add'));
                $this->notify('danger', trans('group_service.save_before_add'));
                return;
            }
        }

        $this->GroupsItems[] = [
            'service_id' => '',
            'quantity' => 1,
            'is_saved' => false,
            'service_name' => '',
            'service_price' => 0
        ];
    }

    public function editService($index)
    {
        foreach ($this->GroupsItems as $key => $groupItem) {
            if (!$groupItem['is_saved']) {
                $this->addError('GroupsItems.' . $key, trans('group_service.save_before_edit'));
                $this->notify('danger', trans('group_service.save_before_edit'));
                return;
            }
        }

        $this->GroupsItems[$index]['is_saved'] = false;
    }

    public function saveService($index)
    {
        $this->resetErrorBag();
        $this->closeAlert();
        $product = $this->allServices->find($this->GroupsItems[$index]['service_id']);
        $this->GroupsItems[$index]['service_name'] = $product->name;
        $this->GroupsItems[$index]['service_price'] = $product->price;
        $this->GroupsItems[$index]['is_saved'] = true;
    }

    public function removeService($index)
    {
        unset($this->GroupsItems[$index]);
        $this->GroupsItems = array_values($this->GroupsItems);
    }

    public function saveGroup()
    {
        $this->resetErrorBag();
        $this->closeAlert();

        try {
            $this->validate([
                'name_group' => [
                    'required', 'string', 'max:255',
                    Rule::unique('group_translations', 'name')
                        ->where('locale', app()->getLocale())
                        ->ignore($this->group_id, 'group_id'), // تجاهل المجموعة اللي بنعدلها
                ],
                'GroupsItems' => 'required|array|min:1',
                'GroupsItems.*.is_saved' => 'accepted',
                'GroupsItems.*.service_id' => 'required|distinct',
                'GroupsItems.*.quantity' => 'required|integer|min:1',
                'discount_value' => 'required|numeric|min:0',
                'taxes' => 'required|numeric|between:0,100',
            ], [
                'name_group.required' => trans('group_service.name_required'),
                'name_group.unique' => trans('group_service.name_unique'),
                'GroupsItems.required' => trans('group_service.services_required'),
                'GroupsItems.*.is_saved.accepted' => trans('group_service.confirm_all'),
                'GroupsItems.*.service_id.required' => trans('group_service.service_required'),
                'GroupsItems.*.service_id.distinct' => trans('group_service.service_distinct'),
                'GroupsItems.*.quantity.*' => trans('group_service.quantity_invalid'),
                'discount_value.*' => trans('group_service.discount_invalid'),
                'taxes.*' => trans('group_service.tax_invalid'),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->notify('danger', $e->validator->errors()->first());
            throw $e;
        }

        // لو تعديل هات المجموعة القديمة، غير كده اعمل جديدة
        $Groups = $this->update_mode ? Group::findOrFail($this->group_id) : new Group();
        $total = 0;

        foreach ($this->GroupsItems as $groupItem) {
            if ($groupItem['is_saved'] && $groupItem['service_price'] && $groupItem['quantity']) {
                // الاجمالي قبل الخصم
                $total += $groupItem['service_price'] * $groupItem['quantity'];
            }
        }

        //الاجمالي قبل الخصم
        $Groups->Total_before_discount = $total;
        // قيمة الخصم
        $Groups->discount_value = $this->discount_value;
        // الاجمالي بعد الخصم
        $Groups->Total_after_discount = $total - ((is_numeric($this->discount_value) ? $this->discount_value : 0));
        //  نسبة الضريبة
        $Groups->tax_rate = $this->taxes;
        // الاجمالي + الضريبة
        $Groups->Total_with_tax = $Groups->Total_after_discount * (1 + (is_numeric($this->taxes) ? $this->taxes : 0) / 100);

        // لو أي خطوة فشلت، مفيش حاجة تتحفظ
        try {
            DB::transaction(function () use ($Groups) {
                $Groups->save();

                // حفظ الترجمة
                $Groups->name = $this->name_group;
                $Groups->notes = $this->notes;
                $Groups->save();

                // حفظ العلاقة (sync بتضيف وتعدل وتمسح)
                $Groups->services()->sync(
                    collect($this->GroupsItems)->mapWithKeys(fn ($item) => [
                        $item['service_id'] => ['quantity' => $item['quantity']],
                    ])->all()
                );
            });
        } catch (\Throwable $e) {
            report($e); // يسجل المشكلة في ملف الـ log
            $this->notify('danger', trans('group_service.error_occurred'));
            return;
        }

        // لازم نختار الرسالة قبل resetForm لأنها بتصفّر update_mode
        if ($this->update_mode) {
            $this->notify('info', trans('group_service.updated_successfully'));
        } else {
            $this->notify('success', trans('group_service.saved_successfully'));
        }

        $this->resetForm();
        $this->show_table = true;
    }

    // حذف مجموعة
    public function delete($id)
    {
        try {
            Group::findOrFail($id)->delete();
            $this->notify('danger', trans('group_service.deleted_successfully'));
        } catch (\Throwable $e) {
            report($e);
            $this->notify('danger', trans('group_service.error_occurred'));
        }
    }

    // show_form_add function to show form to add group_service
    public function show_form_add()
    {
        $this->closeAlert();
        $this->resetForm();
        $this->show_table = false;
    }

    // فضّي الفورم وارجع لوضع الإضافة
    private function resetForm(): void
    {
        $this->resetErrorBag();
        $this->reset('GroupsItems', 'name_group', 'notes', 'discount_value', 'taxes', 'update_mode', 'group_id');
    }

    // function to edit about group_services
    public function edit($id)
    {
        $group = Group::with('translations', 'services.translations')->findOrFail($id);

        $this->resetForm();
        $this->closeAlert();

        $this->show_table = false;
        $this->update_mode = true;
        $this->group_id = $group->id;
        $this->name_group = $group->name;
        $this->notes = $group->notes;
        $this->discount_value = (float) $group->discount_value;
        $this->taxes = (float) $group->tax_rate;

        foreach ($group->services as $service) {
            $this->GroupsItems[] = [
                'service_id' => $service->id,
                'quantity' => $service->pivot->quantity,
                'is_saved' => true,
                'service_name' => $service->name,
                'service_price' => $service->price,
            ];
        }
    }

    public function render()
    {
        $total = 0;
        foreach ($this->GroupsItems as $groupItem) {
            if ($groupItem['is_saved'] && $groupItem['service_price'] && $groupItem['quantity']) {
                $total += $groupItem['service_price'] * $groupItem['quantity'];
            }
        }

        $afterDiscount = max(0, $total - (float) $this->discount_value);

        return $this->view([
            'groups' => Group::with('translations')->get(),
            'subtotal' => $total,
            'total' => $afterDiscount * (1 + (float) $this->taxes / 100),
        ]);
    }
};
?>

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
        @include('Dashboard.Services.Group_Services.index')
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
