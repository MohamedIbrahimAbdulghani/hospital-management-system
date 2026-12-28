<?php

namespace App\Livewire;

use App\Models\Group;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CreateGroupServices extends Component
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

        return view('livewire.group_services.create-group-services', [
            'groups' => Group::with('translations')->get(),
            'subtotal' => $total,
            'total' => $afterDiscount * (1 + (float) $this->taxes / 100),
        ]);
    }
}
