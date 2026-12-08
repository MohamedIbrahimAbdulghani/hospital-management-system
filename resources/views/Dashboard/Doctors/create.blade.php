@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('doctors.add_doctor') }}
@stop
@section('css')
<link href="{{URL::asset('Dashboard/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
{{-- Internal Notify Flash Js Messages --}}
<link href="{{URL::asset('Dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
<link href="{{URL::asset('Dashboard/css/doctor-form.css')}}" rel="stylesheet">
@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <a href="{{ route('admin.doctors.index') }}" style="color: black"><h4 class="my-auto mb-0 content-title">{{ trans('doctors.title_doctors') }}</h4></a>
            <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('doctors.add_doctor') }}</span>
        </div>
    </div>
</div>
@endsection
@section('content')
    {{-- Notify Messages --}}
    @include('Dashboard.messages_alert')

    <div class="row doc-form">
        <div class="col-lg-12">
            <div class="card form-card">
                <form action="{{ route('admin.doctors.store') }}" method="post" autocomplete="off" enctype="multipart/form-data">
                    @csrf

                    <div class="form-head">
                        <div class="icon"><i class="fas fa-user-md"></i></div>
                        <div>
                            <h5>{{ trans('doctors.add_doctor') }}</h5>
                            <small>{{ trans('doctors.title_doctors') }}</small>
                        </div>
                    </div>

                    <div class="form-body">


                        <div class="section-title"><i class="fas fa-id-card"></i> {{ trans('doctors.base_data') }} </div>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label>{{ trans('doctors.doctor_name') }}</label>
                                <div class="input-icon">
                                    <i class="fas fa-user"></i>
                                    <input class="form-control" name="name" type="text" autocomplete="off" value="{{ old('name') }}">
                                </div>
                                @error('name') <span class="invalid-msg">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label>{{ trans('doctors.email') }}</label>
                                <div class="input-icon">
                                    <i class="fas fa-envelope"></i>
                                    <input class="form-control" name="email" type="email" autocomplete="off" readonly onfocus="this.removeAttribute('readonly')" value="{{ old('email') }}">
                                </div>
                                @error('email') <span class="invalid-msg">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label>{{ trans('doctors.password') }}</label>
                                <div class="input-icon">
                                    <i class="fas fa-lock"></i>
                                    <input class="form-control" name="password" type="password" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')">
                                </div>
                                @error('password') <span class="invalid-msg">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3 col-md-6">
                                <label>{{ trans('doctors.phone') }}</label>
                                <div class="input-icon">
                                    <i class="fas fa-phone"></i>
                                    <input class="form-control" name="phone" type="tel" autocomplete="off" value="{{ old('phone') }}">
                                </div>
                                @error('phone') <span class="invalid-msg">{{ $message }}</span> @enderror
                            </div>
                        </div>


                        <div class="mt-3 section-title"><i class="fas fa-stethoscope"></i> {{ trans('doctors.work_data') }}</div>
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label>{{ trans('doctors.section') }}</label>
                                <select name="section_id" class="form-control select2-single">
                                    <option value="" selected disabled>------</option>
                                    @foreach($sections as $section)
                                        <option value="{{ $section->id }}" @selected(old('section_id') == $section->id)>{{ $section->name }}</option>
                                    @endforeach
                                </select>
                                @error('section_id') <span class="invalid-msg">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3 col-md-5">
                                <label>{{ trans('doctors.appointments') }}</label>
                                <select multiple class="form-control" id="appointments" name="appointments[]" data-placeholder="-- حدد المواعيد --">
                                    <option value="" selected disabled>------</option>
                                    @foreach(['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'] as $day)
                                        <option value="{{ $day }}" @selected(in_array($day, old('appointments', [])))>{{ $day }}</option>
                                    @endforeach
                                </select>
                                @error('appointments') <span class="invalid-msg">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3 col-md-3">
                                <label>{{ trans('doctors.price') }}</label>
                                <div class="input-icon">
                                    <i class="fas fa-coins"></i>
                                    <input class="form-control" name="price" type="text" value="{{ old('price', '0.00') }}">
                                </div>
                                @error('price') <span class="invalid-msg">{{ $message }}</span> @enderror
                            </div>
                        </div>


                        <div class="mt-3 section-title"><i class="fas fa-image"></i> {{ trans('doctors.profile_picture') }}</div>
                        <div class="avatar-box">
                            <img id="output" src="{{ URL::asset('Dashboard/img/faces/6.jpg') }}" alt="">
                            <div>
                                <input type="file" accept="image/*" name="photo" id="photo" class="d-none" onchange="loadFile(event)">
                                <label for="photo" class="mb-0 btn btn-outline-primary"><i class="ml-1 fas fa-upload"></i> {{ trans('doctors.choose_profile_picture') }} </label>
                                <div class="hint" style="color: red">* JPG أو PNG - يفضل صورة مربعة</div>
                                @error('photo') <span class="invalid-msg">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-foot">
                        <a href="{{ route('admin.doctors.index') }}" class="btn btn-light">{{ trans('doctors.Close') }}</a>
                        <button type="submit" class="btn btn-primary"><i class="ml-1 fas fa-check"></i> {{ trans('doctors.submit') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
<script src="{{URL::asset('Dashboard/plugins/select2/js/select2.min.js')}}"></script>
{{-- Internal Notify Flash Js Messages --}}
<script src="{{URL::asset('Dashboard/plugins/notify/js/notifIt.js')}}"></script>
<script src="{{URL::asset('Dashboard/plugins/notify/js/notifit-custom.js')}}"></script>
<script>
    $(function () {
        $('.select2-single').select2({ width: '100%', minimumResultsForSearch: Infinity });
        $('#appointments').select2({ width: '100%', closeOnSelect: false });
    });

    function loadFile(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
    }
</script>
@endsection
