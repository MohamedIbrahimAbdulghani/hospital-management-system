<!-- main-sidebar -->
<style>
    .side-menu i.side-menu__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        line-height: 1;
    }
</style>
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar sidebar-scroll">
    <div class="main-sidebar-header active">
        <a class="desktop-logo logo-light active" href="{{ route('home') }}"><img src="{{URL::asset('Dashboard/img/brand/logo.png')}}" class="main-logo" alt="logo"></a>
        <a class="desktop-logo logo-dark active" href="{{ route('home') }}"><img src="{{URL::asset('Dashboard/img/brand/logo-white.png')}}" class="main-logo dark-theme" alt="logo"></a>
        <a class="logo-icon mobile-logo icon-light active" href="{{ route('home') }}"><img src="{{URL::asset('Dashboard/img/brand/favicon.png')}}" class="logo-icon" alt="logo"></a>
        <a class="logo-icon mobile-logo icon-dark active" href="{{ route('home') }}"><img src="{{URL::asset('Dashboard/img/brand/favicon-white.png')}}" class="logo-icon dark-theme" alt="logo"></a>
    </div>
    <div class="main-sidemenu">
        <div class="clearfix app-sidebar__user">
            <div class="dropdown user-pro-body">
                @php
                    // لو المستخدم دكتور وله صورة، نعرضها، وإلا نعرض الصورة الثابتة
                    $doctorImage = auth()->user()?->doctor?->image;
                    $avatar = $doctorImage
                        ? URL::asset('Dashboard/image/doctors/' . $doctorImage->file_name)
                        : URL::asset('Dashboard/img/faces/6.jpg');
                @endphp
                <div class="">
                    <img alt="user-img" class="avatar avatar-xl brround" style="object-fit: cover;" src="{{ $avatar }}"><span class="avatar-status profile-status bg-green"></span>
                </div>
                <div class="user-info">
                    <h4 class="mt-3 mb-0 font-weight-semibold">{{ auth()->user()?->name }}</h4>
                    <span class="mb-0 text-muted">{{ auth()->user()?->email }}</span>
                </div>
            </div>
        </div>
        <ul class="side-menu">
            @if(auth()->check())
                @if(auth()->user()->isAdmin())
                    @include('Dashboard.layouts.sidebars.admin')
                @elseif(auth()->user()->isDoctor())
                    @include('Dashboard.layouts.sidebars.doctor')
                @elseif(auth()->user()->isPatient())
                    @include('Dashboard.layouts.sidebars.patient')
                @elseif(auth()->user()->isHr())
                    @include('Dashboard.layouts.sidebars.hr')
                @elseif(auth()->user()->isRayEmployee())
                    @include('Dashboard.layouts.sidebars.ray_employee')
                @endif
            @endif
        </ul>
    </div>
</aside>
<!-- main-sidebar -->
