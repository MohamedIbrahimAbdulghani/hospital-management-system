<?php

return [

'name' => 'الاسم',
'price' => 'سعر الخدمة',
'status' => 'الحالة',
'notes' => 'الملاحظات',
'created_at'       => 'تاريخ الإضافة',
'Processes'        => 'العمليات',



'services' => 'الخدمات',
'service' => 'خدمة مفردة',
'group_services' => 'مجموعة خدمات',
'insurance_company' => 'شركة التأمين',
'ambulance' => 'الاسعاف',
'ambulance_calls' => 'مكالمات الاسعاف',
'add_service' => 'إضافة خدمة',
'edit_service' => 'تعديل الخدمة',
'delete_service' => 'حذف الخدمة',
'description' => 'الوصف',
'active' => 'مفعل',
'inactive' => 'غير مفعل',
'submit' => 'حفظ',
'close' => 'إغلاق',
'warning' => 'هل أنت متأكد من حذف الخدمة: ',


    // رسائل النجاح (بتظهر في التوستر)
    'add_success'             => 'تمت إضافة الخدمة بنجاح',
    'update_success'          => 'تم تعديل بيانات الخدمة بنجاح',
    'delete_service_message'   => 'تم حذف الخدمة بنجاح',
    'delete_selected_message' => 'تم حذف الخدمات المحددة بنجاح',
    'password_updated'        => 'تم تغيير كلمة المرور بنجاح',
    'change_status_success'   => 'تم تغيير حالة الخدمة بنجاح',

    // رسائل التحقق من صحة البيانات (Validation messages)
    'validation' => [
        'id_required'          => 'رقم الخدمة مطلوب',
        'id_exists'            => 'الخدمة غير موجودة',
        'name_required'        => 'اسم الخدمة مطلوب',
        'name_max'             => 'اسم الخدمة لا يزيد عن 255 حرف',
        'name_unique'          => 'اسم الخدمة موجود قبل كده',
        'description_required' => 'وصف الخدمة مطلوب',
        'price_required'       => 'السعر مطلوب',
        'price_numeric'        => 'السعر لازم يكون رقم',
        'price_min'            => 'السعر لا يمكن أن يكون أقل من صفر',
        'price_max'            => 'السعر كبير جداً',
        'status_required'      => 'حالة الخدمة مطلوبة',
        'status_boolean'       => 'قيمة الحالة غير صحيحة',
    ],



];