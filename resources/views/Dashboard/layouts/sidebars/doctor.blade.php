<li class="side-item side-item-category">{{ __('main-sidebar.category_main') }}</li>
<li class="slide">
    <a class="side-menu__item" href="{{ route('doctor.dashboard') }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M5 5h4v6H5zm10 8h4v6h-4zM5 17h4v2H5zM15 5h4v2h-4z" opacity=".3"/><path d="M3 13h8V3H3v10zm2-8h4v6H5V5zm8 16h8V11h-8v10zm2-8h4v6h-4v-6zM13 3v6h8V3h-8zm6 4h-4V5h4v2zM3 21h8v-6H3v6zm2-4h4v2H5v-2z"/></svg>
        <span class="side-menu__label">{{ __('main-sidebar.dashboard') }}</span>
    </a>
</li>
<li class="slide">
    <a class="side-menu__item" data-toggle="slide" href="javascript:void(0);">
        <i class="side-menu__icon fas fa-stethoscope"></i>
        <span class="side-menu__label">{{ __('main-sidebar.doctor_examinations') }}</span>
        <i class="angle fe fe-chevron-down"></i>
    </a>
    <ul class="slide-menu">
        <li><a class="slide-item" href="{{ route('doctor.invoices.index') }}">{{ __('main-sidebar.examinations_list') }}</a></li>
        <li><a class="slide-item" href="{{ route('doctor.completed_invoices') }}">{{ __('main-sidebar.completed_examinations') }}</a></li>
        <li><a class="slide-item" href="{{ route('doctor.review_invoices') }}">{{ __('main-sidebar.reviews_list') }}</a></li>
    </ul>
</li>
