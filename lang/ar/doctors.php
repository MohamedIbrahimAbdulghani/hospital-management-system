<?php

return [
    // عناوين الصفحات
    'title_doctors'    => 'الأطباء',
    'view_all_doctors' => 'عرض جميع الأطباء',
    'add_doctor'       => 'إضافة طبيب',
    'edit_data'        => 'تعديل البيانات',
    'delete_data'      => 'حذف البيانات',

    // أعمدة الجدول وخانات الفورم
    'doctor_name'      => 'اسم الطبيب',
    'email'            => 'البريد الإلكتروني',
    'password'         => 'كلمة المرور',
    'phone'            => 'رقم الهاتف',
    'section'          => 'القسم',
    'appointments'     => 'المواعيد',
    'image'            => 'الصورة',
    'status'           => 'الحالة',
    'created_at'       => 'تاريخ الإضافة',
    'Processes'        => 'العمليات',
    'available'        => 'متاح',
    'not_available'    => 'غير متاح',

    // عناوين أقسام الفورم
    'base_data'              => 'البيانات الأساسية',
    'work_data'              => 'بيانات العمل',
    'profile_picture'        => 'صورة الملف الشخصي',
    'choose_profile_picture' => 'اختر صورة',

    // نصوص كانت مكتوبة جوه الصفحات
    'select_appointments' => '-- حدد المواعيد --',
    'photo_hint'          => '* JPG أو PNG - يفضل صورة مربعة',
    'photo_hint_edit'     => '* إذا لم تختر صورة جديدة ستبقى الصورة الحالية',
    'password_hint_edit'  => 'اتركها فارغة إذا لم ترد تغيير كلمة المرور',

    // أزرار ونوافذ
    'Close'               => 'إغلاق',
    'submit'              => 'تأكيد',
    'Warning'             => 'هل أنت متأكد من عملية الحذف؟',
    'delete_doctors'      => 'حذف طبيب',
    'delete_all_selected' => 'حذف المحدد',
    'change_password'     => 'تغيير كلمة المرور',
    'change_status'       => 'تغيير الحالة',
    'update_password'     => 'تغيير كلمة مرور',
    'new_password'        => 'كلمة المرور الجديدة',
    'confirm_password'    => 'تأكيد كلمة المرور',

    // رسائل النجاح (بتظهر في التوستر)
    'add_success'             => 'تمت إضافة الطبيب بنجاح',
    'update_success'          => 'تم تعديل بيانات الطبيب بنجاح',
    'delete_doctor_message'   => 'تم حذف الطبيب بنجاح',
    'delete_selected_message' => 'تم حذف الأطباء المحددين بنجاح',
    'password_updated'        => 'تم تغيير كلمة المرور بنجاح',
    'change_status_success'   => 'تم تغيير حالة الطبيب بنجاح',

    // رسائل الفاليديشن
    'phone_unique'          => 'رقم الهاتف مستخدم من قبل',
    'appointments_required' => 'يجب اختيار يوم واحد على الأقل من مواعيد الطبيب',
    'password_required'     => 'اكتب كلمة المرور الجديدة',
    'password_min'          => 'كلمة المرور يجب ألا تقل عن 8 أحرف',
    'password_confirmed'    => 'كلمة المرور وتأكيدها غير متطابقين',

    'validation' => [
        'name_required'         => 'اسم الطبيب مطلوب',
        'name_max'              => 'اسم الطبيب طويل جداً (الحد الأقصى 255 حرفاً)',
        'email_required'        => 'البريد الإلكتروني مطلوب',
        'email_email'           => 'اكتب بريداً إلكترونياً صحيحاً',
        'email_unique'          => 'هذا البريد الإلكتروني مستخدم من قبل',
        'password_required'     => 'كلمة المرور مطلوبة',
        'password_min'          => 'كلمة المرور يجب ألا تقل عن 8 أحرف',
        'password_confirmed'    => 'كلمة المرور وتأكيدها غير متطابقين',
        'phone_max'             => 'رقم الهاتف طويل جداً (الحد الأقصى 20 رقماً)',
        'phone_unique'          => 'رقم الهاتف مستخدم من قبل',
        'section_required'      => 'اختر القسم',
        'section_exists'        => 'القسم المختار غير موجود',
        'appointments_required' => 'اختر يوماً واحداً على الأقل من مواعيد الطبيب',
        'appointments_exists'   => 'أحد الأيام المختارة غير صحيح',
        'photo_image'           => 'الملف المرفوع يجب أن يكون صورة',
        'photo_max'             => 'حجم الصورة يجب ألا يزيد عن 2 ميجابايت',
        'doctor_not_found'      => 'الطبيب غير موجود',
        'invalid_request'       => 'الطلب غير صحيح',
        'select_at_least_one'   => 'اختر طبيباً واحداً على الأقل',
    ],

    // لوحة تحكم الطبيب
    'dashboard' => [
        'page_title'       => 'بوابة الطبيب - المستشفى',
        'portal_title'     => 'بوابة الطبيب',
        'welcome'          => 'أهلاً بك',
        'working_days'     => 'أيام العمل',
        'no_section'       => 'غير محدد',
        'no_working_days'  => 'لم يتم تحديد أيام عمل بعد',
        'profile_card'     => 'بيانات الطبيب وجدول العمل',
        'profile_subtitle' => 'عرض بياناتك المسجلة والقسم الطبي وأيام الدوام الأسبوعية',
        'days_count'       => 'عدد أيام العمل',
        'no_profile_title' => 'لا يوجد ملف طبيب مسجل',
        'no_profile_body'  => 'حسابك غير مرتبط بسجل طبيب في جدول الأطباء حالياً. يرجى التواصل مع إدارة المستشفى لاستكمال بياناتك.',
    ],
];