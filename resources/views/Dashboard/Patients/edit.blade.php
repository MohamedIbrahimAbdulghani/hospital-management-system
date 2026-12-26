@extends('Dashboard.layouts.master')
@section('title')
    {{ trans('patients.edit_patient') }}
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <a href="{{ route('admin.patients.index') }}" class="text-dark"><h4 class="my-auto mb-0 content-title">{{ trans('patients.patients') }}</h4></a>
                <span class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{ trans('patients.edit_patient') }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    @include('Dashboard.messages_alert')
    <!-- row -->
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.patients.update', $patient->id) }}" method="post" autocomplete="off">
                        @method('PUT')
                        @csrf
                        <input type="hidden" name="id" value="{{ $patient->id }}">
                        <h6 class="mt-3 mb-3 text-primary">{{ trans('patients.account_info') }}</h6>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>{{ trans('patients.name') }}</label>
                                <input type="text" name="name" value="{{ old('name', $patient->name ?? $patient->user->name) }}" class="form-control @error('name') is-invalid @enderror">
                                @error('name')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>{{ trans('patients.email') }}</label>
                                <input type="email" name="email" value="{{ old('email', $patient->user->email) }}" class="form-control @error('email') is-invalid @enderror">
                                @error('email')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>{{ trans('patients.phone') }}</label>
                                <input type="text" name="phone" value="{{ old('phone', $patient->user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                                @error('phone')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <h6 class="mt-3 mb-3 text-primary">{{ trans('patients.personal_info') }}</h6>
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label>{{ trans('patients.national_id') }}</label>
                                <input type="text" name="national_id" value="{{ old('national_id', $patient->national_id) }}" class="form-control @error('national_id') is-invalid @enderror">
                                @error('national_id')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 form-group">
                                <label>{{ trans('patients.birth_date') }}</label>
                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="form-control @error('date_of_birth') is-invalid @enderror">
                                @error('date_of_birth')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 form-group">
                                <label>{{ trans('patients.gender') }}</label>
                                <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                                    <option value="">{{ trans('patients.choose') }}</option>
                                    @foreach (['male', 'female'] as $value)
                                        <option value="{{ $value }}" @selected(old('gender', $patient->gender) == $value)>{{ trans('patients.' . $value) }}</option>
                                    @endforeach
                                </select>
                                @error('gender')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 form-group">
                                <label>{{ trans('patients.blood_type') }}</label>
                                <select name="blood_type" class="form-control @error('blood_type') is-invalid @enderror">
                                    <option value="">{{ trans('patients.choose') }}</option>
                                    @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $value)
                                        <option value="{{ $value }}" @selected(old('blood_type', $patient->blood_type) == $value)>{{ $value }}</option>
                                    @endforeach
                                </select>
                                @error('blood_type')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 form-group">
                                <label>{{ trans('patients.marital_status') }}</label>
                                <select name="marital_status" class="form-control @error('marital_status') is-invalid @enderror">
                                    <option value="">{{ trans('patients.choose') }}</option>
                                    @foreach (['single', 'married', 'divorced', 'widowed'] as $value)
                                        <option value="{{ $value }}" @selected(old('marital_status', $patient->marital_status) == $value)>{{ trans('patients.' . $value) }}</option>
                                    @endforeach
                                </select>
                                @error('marital_status')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 form-group">
                                <label>{{ trans('patients.nationality') }}</label>
                                <select name="nationality" class="form-control @error('nationality') is-invalid @enderror">
                                    <option value="">{{ trans('patients.choose') }}</option>
                                    @foreach (array_keys(trans('patients.nationalities')) as $value)
                                        <option value="{{ $value }}" @selected(old('nationality', $patient->nationality) == $value)>{{ trans('patients.nationalities.' . $value) }}</option>
                                    @endforeach
                                </select>
                                @error('nationality')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 form-group">
                                <label>{{ trans('patients.city') }}</label>
                                <input type="text" name="city" value="{{ old('city', $patient->city) }}" class="form-control @error('city') is-invalid @enderror">
                                @error('city')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3 form-group">
                                <label>{{ trans('patients.address') }}</label>
                                <input type="text" name="address" value="{{ old('address', $patient->address) }}" class="form-control @error('address') is-invalid @enderror">
                                @error('address')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <h6 class="mt-3 mb-3 text-primary">{{ trans('patients.emergency_info') }}</h6>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>{{ trans('patients.emergency_contact_name') }}</label>
                                <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}" class="form-control @error('emergency_contact_name') is-invalid @enderror">
                                @error('emergency_contact_name')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>{{ trans('patients.emergency_contact_phone') }}</label>
                                <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}" class="form-control @error('emergency_contact_phone') is-invalid @enderror">
                                @error('emergency_contact_phone')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>{{ trans('patients.emergency_contact_relation') }}</label>
                                <input type="text" name="emergency_contact_relation" value="{{ old('emergency_contact_relation', $patient->emergency_contact_relation) }}" class="form-control @error('emergency_contact_relation') is-invalid @enderror">
                                @error('emergency_contact_relation')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <h6 class="mt-3 mb-3 text-primary">{{ trans('patients.medical_info') }}</h6>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>{{ trans('patients.allergies') }}</label>
                                <textarea name="allergies" rows="3" class="form-control @error('allergies') is-invalid @enderror">{{ old('allergies', $patient->allergies) }}</textarea>
                                @error('allergies')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>{{ trans('patients.chronic_diseases') }}</label>
                                <textarea name="chronic_diseases" rows="3" class="form-control @error('chronic_diseases') is-invalid @enderror">{{ old('chronic_diseases', $patient->chronic_diseases) }}</textarea>
                                @error('chronic_diseases')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <button class="btn btn-success">{{ trans('patients.save_changes') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection
