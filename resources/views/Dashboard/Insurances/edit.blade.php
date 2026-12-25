@extends('Dashboard.layouts.master')
@section('css')

    <!--Internal   Notify -->
    <link href="{{ URL::asset('Admin/assets/plugins/notify/css/notifIt.css') }}" rel="stylesheet"/>
@endsection
@section('title')
    {{trans('insurances.edit_insurance')}}
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="my-auto mb-0 content-title">{{trans('insurances.services')}}</h4>
                    <a href="{{ route('admin.insurances.index') }}" class="mt-1 mb-0 mr-2 text-muted tx-13">/ {{trans('insurances.insurance')}}</a>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row -->
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('admin.insurances.update','test')}}" method="post">
                        @method('PUT')
                        @csrf
                        {{-- input hidden value => id   --}}
                        <input type="hidden" name="id" value="{{$insurances->id}}">
                        <div class="row">
                            <div class="col">
                                <label>{{trans('insurances.company_code')}}</label>
                                <input type="text" name="insurance_code" value="{{$insurances->insurance_code}}" class="form-control @error('insurance_code') is-invalid @enderror">
                                @error('insurance_code')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col">
                                <label>{{trans('insurances.company_name')}}</label>
                                <input type="text" name="name" value="{{$insurances->name}}"  class="form-control @error('name') is-invalid @enderror">
                                @error('name')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col">
                                <label>{{trans('insurances.discount_percentage')}} %</label>
                                <input type="number" name="discount_percentage" value="{{$insurances->discount_percentage}}"  class="form-control @error ('discount_percentage') is-invalid @enderror">
                                @error('discount_percentage')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col">
                                <label>{{trans('insurances.company_rate')}} %</label>
                                <input type="number" name="company_rate"
                                    value="{{$insurances->company_rate}}"  class="form-control @error ('company_rate') is-invalid @enderror">
                                @error('company_rate')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col">
                                <label>{{trans('insurances.notes')}}</label>
                                <textarea rows="5" cols="10" class="form-control" name="notes">{{$insurances->notes}}</textarea>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col d-flex align-items-center">
                                <label class="mb-0" for="exampleCheck1">{{trans('insurances.activation_status')}}</label>
                                <input name="status" {{$insurances->status == 1 ? 'checked' : ''}} value="1" type="checkbox" class="mx-2" id="exampleCheck1">
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col">
                                <button class="btn btn-success">{{trans('insurances.save_changes')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection
@section('js')
    <!--Internal  Notify js -->
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('Dashboard/plugins/notify/js/notifit-custom.js')}}"></script>
@endsection
