<?php

namespace App\Repositories\Doctors;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Section;
use App\Models\User;
use App\Repositories\Doctors\DoctorRepositoryInterface;
use App\Traits\UploadTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoctorRepository implements DoctorRepositoryInterface {

    use UploadTrait;

    public function index()
    {
        $doctors = Doctor::all();
        return view('Dashboard.Doctors.index', compact('doctors'));
    }
    public function create()
    {
        $sections = Section::all();
        $appointments = Appointment::all();
        return view('Dashboard.Doctors.create', compact('sections', 'appointments'));
    }
    public function store($request)
    {
            $days = Appointment::whereIn('id', $request->appointments)->get();

            $appointmentsAr = $days->map(fn ($d) => $d->translate('ar')?->name)->filter()->implode('، ');
            $appointmentsEn = $days->map(fn ($d) => $d->translate('en')?->name)->filter()->implode(', ');

        DB::beginTransaction();
        try {
            // insert in user
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'phone'    => $request->phone,
                'role'     => 'doctor',
            ]);
            // insert doctor
            $doctor = Doctor::create([
                'user_id'      => $user->id,
                'section_id'   => $request->section_id,
                'price'        => $request->price,
                'status'       => 1,
                'name'         => $request->name,
                'ar'         => ['appointments' => $appointmentsAr],
                'en'         => ['appointments' => $appointmentsEn],
            ]);
            // insert image (use UploadTrait())
            $this->verifyAndStoreImage($request, 'photo', 'doctors', 'upload_image', $doctor->id, Doctor::class);
            DB::commit();
            flash(trans('doctors.add_success'))->success();
            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollBack();
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }
    public function edit($id) {

    }
    public function update($request, $id) {
        return $request;
    }

    public function destroy($request) {
    if($request->page_id == 1) {
        // مسح دكتور واحد
        if($request->file_name) {
            $this->deleteAttachment('upload_image', 'doctors/' . $request->file_name, $request->id, $request->file_name, Doctor::class);
        }
        $doctor = Doctor::findOrFail($request->id);
        $user = $doctor->user;
        $doctor->delete();
        // $user?->delete();

        flash(trans('doctors.delete_doctor_message'))->success();
        return redirect()->back();
        } else {
            // مسح مجموعة دكاترة
            $delete_select_id = explode(',', $request->delete_select_id);

            foreach($delete_select_id as $ids_doctors) {
                $doctor = Doctor::findOrFail($ids_doctors);
                if($doctor->image) {
                    // delete image (use UploadTrait())
                    $this->deleteAttachment('upload_image','doctors/'.$doctor->image->file_name,$ids_doctors,$doctor->image->file_name, Doctor::class);
                }

                $user = $doctor->user;
                $doctor->delete();
                // $user?->delete();
            }

            flash(trans('doctors.delete_all_selected'))->success();
            return redirect()->back();
        }
    }
}
