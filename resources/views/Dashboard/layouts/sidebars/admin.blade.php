<li class="side-item side-item-category">{{ __('main-sidebar.category_main') }}</li>
<li class="slide">
    <a class="side-menu__item" href="{{ route('admin.dashboard') }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M5 5h4v6H5zm10 8h4v6h-4zM5 17h4v2H5zM15 5h4v2h-4z" opacity=".3"/><path d="M3 13h8V3H3v10zm2-8h4v6H5V5zm8 16h8V11h-8v10zm2-8h4v6h-4v-6zM13 3v6h8V3h-8zm6 4h-4V5h4v2zM3 21h8v-6H3v6zm2-4h4v2H5v-2z"/></svg>
        <span class="side-menu__label">{{ __('main-sidebar.dashboard') }}</span>
    </a>
</li>
{{-- <li class="slide">
    <a class="side-menu__item" href="{{ route('home') }}">
        <i class="ml-2 mr-2 side-menu__icon fas fa-phone-volume text-danger"></i>
        <span class="side-menu__label">{{ __('main-sidebar.site_emergency_settings') }}</span>
    </a>
</li> --}}
<li class="slide">
    <a class="side-menu__item" data-toggle="slide" href="javascript:void(0);">
        <i class="side-menu__icon fas fa-hospital-alt"></i>
        <span class="side-menu__label">{{ __('main-sidebar.sections') }}</span>
        <i class="angle fe fe-chevron-down"></i>
    </a>
    <ul class="slide-menu">
        <li><a class="slide-item" href="{{ route('admin.sections.index') }}">{{ __('sections.view_all_sections') }}</a></li>
    </ul>
</li>
<li class="slide">
    <a class="side-menu__item" data-toggle="slide" href="javascript:void(0);">
        <i class="side-menu__icon fas fa-user-md"></i>
        <span class="side-menu__label">{{ __('main-sidebar.doctors') }}</span>
        <i class="angle fe fe-chevron-down"></i>
    </a>
    <ul class="slide-menu">
        <li><a class="slide-item" href="{{ route('admin.doctors.index') }}">{{ __('doctors.view_all_doctors') }}</a></li>
    </ul>
</li>
<li class="slide">
    <a class="side-menu__item" data-toggle="slide" href="javascript:void(0);">
        <i class="side-menu__icon fas fa-briefcase-medical"></i>
        <span class="side-menu__label">{{ __('main-sidebar.services') }}</span>
        <i class="angle fe fe-chevron-down"></i>
    </a>
    <ul class="slide-menu">
        <li><a class="slide-item" href="{{ route('admin.services.index') }}">{{ __('main-sidebar.service') }}</a></li>
        <li><a class="slide-item" href="{{ route('admin.group-services.create') }}">{{ __('main-sidebar.group_services') }}</a></li>
        <li><a class="slide-item" href="{{ route('admin.insurances.index') }}">{{ __('main-sidebar.insurance_company') }}</a></li>
        <li><a class="slide-item" href="{{ route('admin.ambulances.index') }}">{{ __('main-sidebar.ambulance') }}</a></li>
    </ul>
</li>
<li class="slide">
    <a class="side-menu__item" data-toggle="slide" href="javascript:void(0);">
        <i class="side-menu__icon fas fa-user-injured"></i>
        <span class="side-menu__label">{{ __('main-sidebar.patients') }}</span>
        <i class="angle fe fe-chevron-down"></i>
    </a>
    <ul class="slide-menu">
        <li><a class="slide-item" href="{{ route('admin.patients.create') }}">{{ __('patients.add_patient') }}</a></li>
        <li><a class="slide-item" href="{{ route('admin.patients.index') }}">{{ __('patients.patients_list') }}</a></li>
    </ul>
</li>
<li class="slide">
    <a class="side-menu__item" data-toggle="slide" href="javascript:void(0);">
        <i class="side-menu__icon fas fa-file-invoice-dollar"></i>
        <span class="side-menu__label">{{ __('main-sidebar.invoices') }}</span>
        <i class="angle fe fe-chevron-down"></i>
    </a>
    <ul class="slide-menu">
        <li><a class="slide-item" href="{{ route('admin.single-invoices') }}">{{ __('invoices.invoice_service') }}</a></li>
        <li><a class="slide-item" href="{{ route('admin.group-invoices') }}">{{ __('invoices.group-invoices') }}</a></li>
    </ul>
</li>
<li class="slide">
    <a class="side-menu__item" data-toggle="slide" href="javascript:void(0);">
        <i class="side-menu__icon fas fa-wallet"></i>
        <span class="side-menu__label">{{ __('main-sidebar.accounting') }}</span>
        <i class="angle fe fe-chevron-down"></i>
    </a>
    <ul class="slide-menu">
        <li><a class="slide-item" href="{{ route('admin.receipts.index') }}">{{ __('main-sidebar.receipt') }}</a></li>
        <li><a class="slide-item" href="{{ route('admin.payments.index') }}">{{ __('main-sidebar.payment') }}</a></li>
    </ul>
</li>
<li class="slide">
    <a class="side-menu__item" data-toggle="slide" href="javascript:void(0);">
        <i class="side-menu__icon fas fa-x-ray"></i>
        <span class="side-menu__label">{{ __('main-sidebar.radiology') }}</span>
        <i class="angle fe fe-chevron-down"></i>
    </a>
    <ul class="slide-menu">
        <li><a class="slide-item" href="{{ route('admin.ray_employees.index') }}">{{ __('main-sidebar.ray_employees_list') }}</a></li>
        <li><a class="slide-item" href="{{ route('admin.rays.index') }}">{{ __('main-sidebar.ray_examinations_list') }}</a></li>
    </ul>
</li>
