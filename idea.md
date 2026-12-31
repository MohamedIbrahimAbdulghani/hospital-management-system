# Hospital Management System — Project Guide & AI Rules (`idea.md`)

> **الغرض من الملف ده:** مرجع شامل لفكرة المشروع، الـ Architecture، وأسلوب الكود المفضل. أي أداة AI تشتغل على المشروع ده لازم تقرأ الملف ده الأول وتمشي على قواعده بالحرف من غير تأليف أو إضافات غير مطلوبة.

---

## 1. قواعد أساسية لأي AI بيشتغل على المشروع (Strict Rules)

1. **افحص الموجود قبل ما تكتب سطر واحد:**
   - قبل ما تنشئ أي ملف (`Migration`, `Model`, `Controller`, `Repository`, `Request`, `View`, `Route`)، افحص المشروع الأول وشوف إيه اللي موجود وإيه اللي ناقص.
   - اعرض لي **قائمة تاسكات مختصرة وواضحة** باللي فهمته، **وما تبدأش تنفيذ غير لما أقولك "ابدأ"**.
2. **ما تعملش إضافات من دماغك:**
   - نفّذ المطلوب بالضبط بنفس الاستراكتشر اللي ماشي بيه المشروع.
   - ما تنشئش ملفات ترجمة جديدة مكررة؛ زوّد المفاتيح الناقصة في الملفات الموجودة جوه `lang/ar/` و`lang/en/` مع الحفاظ على المفاتيح القديمة وقيمها.
3. **قاعدة البيانات والـ Migrations:**
   - **ممنوع** تشغّل `php artisan migrate` أو أي أمر يغيّر الداتابيز بنفسك — اكتب الـ migration وقولي أشغله أنا.
   - ما تعدلش جداول موجودة إلا لو طلبت منك ده.
4. **البساطة والوضوح:**
   - استخدم أرقام واضحة (`1`, `2`, `3`) للحالات والأنواع مع **كومنتات عربي مصرية بسيطة** توضح معنى كل رقم، بدل تعقيد الـ `const` أو الـ abstractions الزيادة إلا لو طلبتها.
   - في أي صفحة فيها علاقات Eloquent، استخدم `with([...])` (Eager Loading) و`?->` في الـ Blade عشان نتفادى مشاكل الـ `null` وN+1.
5. **دعم اللغتين:**
   - أي نص يظهر للمستخدم أو رسالة Validation لازم يكون مترجم **عربي وإنجليزي** (`lang/ar/` و`lang/en/`).

---

## 2. نبذة عن المشروع والـ Tech Stack

نظام إدارة مستشفى متكامل متعدد البوابات (Multi-Portal Hospital Management System).

- **Framework:** Laravel 13 (PHP 8.3+)
- **Frontend / UI:** Blade + Bootstrap 4 (قالب Valex) + Livewire + FontAwesome 5 + AmazeUI Datetimepicker
- **Auth & Security:** Laravel Fortify (دخول بالبريد أو الموبايل + 2FA OTP/TOTP + Audit Logs)
- **Permissions & Roles:** هجين بين عمود `users.role` و`spatie/laravel-permission` (مع مزامنة تلقائية في `User::booted()` وMiddleware `EnsureUserRole`)
- **Localization:** `mcamara/laravel-localization` (`ar` / `en`) + `astrotomic/laravel-translatable` لجداول الترجمة (`*_translations`)
- **Notifications / Alerts:** `laracasts/flash` + `notifIt.js`

---

## 3. البوابات والأدوار (Roles)

1. **`admin`:** إدارة المستشفى بالكامل (الأقسام، الأطباء، الخدمات المفردة والمجمعة، التأمين، الإسعاف، المرضى، الفواتير، سندات القبض والصرف، إعدادات الموقع).
2. **`doctor`:** بوابة الطبيب (داشبورد الطبيب، الكشوفات: تحت الإجراء / مكتملة / مراجعة، إضافة تشخيص، تحديد مراجعة، طلبات الأشعة، سجل المريض الطبي).
3. **`hr`:** بوابة الموارد البشرية (قيد التطوير — حالياً `/hr/dashboard` فقط).
4. **`patient`:** بوابة المريض (قيد التطوير — حالياً `/patient/dashboard` فقط).

---

## 4. خريطة الـ Structure المفضلة للمشروع

كل بوابة مفصولة بوضوح في الـ Routes والـ Controllers والـ Repositories والـ Views والـ Sidebars:

```text
├── routes/
│   ├── web.php                 # الصفحة الرئيسية، Auth، 2FA، تبديل اللغة، الإعدادات
│   ├── admin.php               # مسارات الأدمن (prefix: admin, name: admin., middleware: auth, role:admin)
│   ├── doctor.php              # مسارات الدكتور (prefix: doctor, name: doctor., middleware: auth, role:doctor)
│   ├── hr.php                  # مسارات HR (prefix: hr, name: hr., middleware: auth, role:hr)
│   └── patient.php             # مسارات المريض (prefix: patient, name: patient., middleware: auth, role:patient)
│   # كلهم مسجلين في bootstrap/app.php تحت middleware('web')
│
├── app/Http/Controllers/Dashboard/
│   ├── Admin/                  # كنترولرز إدارة الأدمن (Section, Doctor, Patient, Insurance, Ambulance, Receipt, Payment...)
│   ├── Doctor/                 # كنترولرز بوابة الطبيب (DoctorController, InvoiceController, DiagnosisController, RayController)
│   ├── HrDashboardController.php
│   └── PatientDashboardController.php
│
├── app/Repositories/
│   ├── Admin/                  # Repositories خاصة بإدارة الأدمن (Ambulances, Doctors, Finances, Insurances, Patients, Sections, Services)
│   └── Doctor/                 # Repositories خاصة ببوابة الطبيب (DoctorRepository, DoctorInvoiceRepository, DiagnosisRepository, RayRepository)
│   # كل Repository له Interface ومربوط في app/Providers/RepositoryServiceProvider.php
│
├── app/Http/Requests/          # كل الـ Validation في FormRequest (مثل StoreDiagnosisRequest, StoreReviewRequest, StoreRayRequest...)
├── app/Livewire/               # مكونات Livewire (CreateGroupServices, SingleInvoices, GroupInvoices)
│
└── resources/views/Dashboard/
    ├── Admin/                  # صفحات وCRUDs الأدمن (Doctors, Patients, Sections, Services, Insurances, Ambulances, Receipts, Payments)
    ├── Doctor/                 # صفحات بوابة الطبيب (dashboard, Invoices/index, add_diagnosis, add_review, xray_conversion, edit_ray, delete_ray, patient_details)
    ├── HR/
    ├── Patient/
    └── layouts/
        ├── main-sidebar.blade.php
        └── sidebars/           # قوائم جانبية منفصلة لكل دور (admin.blade.php, doctor.blade.php, hr.blade.php, patient.blade.php)
```

---

## 5. أسلوب كتابة الكود (Conventions)

### أ) الـ Models والـ Migrations
- استخدام `protected $guarded = [];` في الموديلز (ما عدا `User`, `HrStaff`, `AuditLog`, `SiteSetting` اللي بتستخدم `$fillable`).
- العلاقات مكتوبة بوضوح (`belongsTo`, `hasMany`, `hasOne`, `belongsToMany`, `morphOne`).
- عند وجود عمليات حفظ في أكتر من جدول، لازم تستخدم `DB::beginTransaction()` و`DB::commit()` / `DB::rollBack()`.

### ب) الـ Controllers والـ Repositories
- الـ Controller بياخد الـ `FormRequest` ويستدعي الـ Repository عن طريق الـ Interface المحقون في `__construct()`.
- الـ Repository بيتعامل مع الداتابيز ويرجع الـ `view(...)` أو `redirect()->back()` مع `flash(__('...'))->success()` (أو `withErrors(['error' => $e->getMessage()])`).
- عند استيراد Interfaces/Repositories متشابهة في الاسم بين `Admin` و`Doctor` جوه `RepositoryServiceProvider.php`، استخدم أسماء مستعارة (`as`) مثل `DoctorPortalRepository` و`DoctorPortalRepositoryInterface`.

### ج) الفلترة حسب المستخدم الحالي
- في بوابة الطبيب، جدول `invoices` و`diagnostics` و`rays` بيرتبطوا بـ **`doctors.id`** وليس `users.id`!
- لذلك دايماً تجيب ملف الطبيب الأول:
  ```php
  $doctor = Doctor::where('user_id', Auth::id())->first();
  ```
  وبعدين تستخدم `$doctor->id`.
- وفي تعديل أو حذف بيانات الطبيب (زي `RayRepository::update` و`destroy`)، لازم تتحقق في الـ Backend إن `$ray->doctor_id === $doctor->id` قبل التنفيذ.

### د) الـ Validation والترجمة
- كل Form لازم يكون لها `FormRequest` في `app/Http/Requests/` وفيها دالة `messages()` بتقرأ من `__('file.validation.key')`.
- ملفات الترجمة الأساسية في `lang/ar/` و`lang/en/`:
  `invoices.php`, `doctors.php`, `patients.php`, `sections.php`, `services.php`, `insurances.php`, `ambulances.php`, `receipts.php`, `payments.php`, `main-sidebar.php`, `auth.php`.

### هـ) الـ Views والـ Popups (Modals)
- الصفحات ترث `@extends('Dashboard.layouts.master')`.
- الـ Popups (إضافة، تعديل، حذف) تتحط في ملفات Blade مستقلة جوه نفس الفولدر وتستدعى بـ `@include(...)`، والعمليات جوه الجداول تتحط في Bootstrap Dropdown.
- لإظهار رسائل النجاح والأخطاء: `@include('Dashboard.messages_alert')` مع `notifIt.css` و`notifIt.js`.

---

## 6. أهم الجداول والحالات الحالية في الداتابيز

- **جدول `invoices` (موحد للمفرد والمجموع):**
  - `invoice_type`: `1` = فاتورة مفردة (`service_id` + `group_id = null`) | `2` = فاتورة مجموعة (`group_id` + `service_id = null`)
  - `payment_type`: `1` = نقدي (يتسجل في `fund_accounts`) | `2` = آجل (يتسجل في `patient_accounts`)
  - `invoice_status`: `1` = تحت الإجراء | `2` = مراجعة | `3` = مكتملة
- **جدول `fund_accounts` و`patient_accounts`:**
  - مربوطين بـ `invoice_id` و`receipt_id` و`payment_id`.
- **جدول `diagnostics`:**
  - `date`, `diagnosis`, `medicine`, `review_date` (nullable), `invoice_id`, `patient_id`, `doctor_id`.
- **جدول `rays`:**
  - `description`, `invoice_id`, `patient_id`, `doctor_id`.
- **جدول `site_settings`:**
  - بيانات المستشفى الديناميكية (`emergency_phone`, `hotline_phone`, `hospital_address_ar`, `hospital_address_en`, `hospital_email`) وتُقرأ عبر `SiteSetting::get($key, $default)`.

---

## 7. حالة المشروع الحالية (فين واقفين دلوقتي؟)

- **تم إنجازه:**
  - نظام الدخول الموحد + 2FA + AuditLog + تعدد اللغات (`ar` / `en`).
  - بوابة الأدمن بالكامل + توحيد الفواتير (`SingleInvoices` و`GroupInvoices`) على جدول `invoices` + بيانات المستشفى الديناميكية في الطباعة.
  - فصل الـ Routes والـ Sidebars والـ Repositories لكل دور.
  - بوابة الدكتور: الرئيسية، الكشوفات (تحت الإجراء / مكتملة / مراجعات مع تاريخ المراجعة)، إضافة تشخيص، تحديد مراجعة (بـ `amazeui-datetimepicker`)، طلبات الأشعة (إضافة / تعديل / حذف بصلاحية الطبيب صاحب الطلب)، وصفحة سجل المريض (`vtimeline` + تابات + بطاقة المريض الطبية المختصرة).
- **الخطوات القادمة (قيد التخطيط):**
  - التحويل إلى المختبر (`laboratories`) وتفعيل تاب المختبر في سجل المريض.
  - حذف/إدارة الفاتورة من جهة الطبيب (لو مطلوب).
  - بوابات فني الأشعة، فني المختبر، المريض (`patient`)، والموارد البشرية (`hr`).
