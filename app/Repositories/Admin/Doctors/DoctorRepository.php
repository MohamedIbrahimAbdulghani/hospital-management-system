<?php

namespace App\Repositories\Admin\Doctors;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Section;
use App\Models\User;
use App\Repositories\Admin\Doctors\DoctorRepositoryInterface;
use App\Traits\UploadTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoctorRepository implements DoctorRepositoryInterface {

    use UploadTrait;

    public function index()
    {
        $doctors = Doctor::all();
        return view('Dashboard.Admin.Doctors.index', compact('doctors'));
    }
    public function create()
    {
        $sections = Section::all();
        $appointments = Appointment::all();
        return view('Dashboard.Admin.Doctors.create', compact('sections', 'appointments'));
    }
    public function store($request)
    {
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
                'status'       => 1,
                'name'         => $request->name,
            ]);

             // insert appointments in the pivot table
            $doctor->appointments()->sync($request->appointments ?? []);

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
        $doctor = Doctor::findOrFail($id);
        $sections = Section::all();
        $appointments = Appointment::all();
        return view('Dashboard.Admin.Doctors.edit', compact('doctor', 'sections', 'appointments'));
    }
    public function update($request, $id) {
        DB::beginTransaction();
        try {
            $doctor = Doctor::findOrFail($id);

            // update user
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ];
            // الباسورد بيتغير بس لو اتكتب
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $doctor->user->update($userData);

            // update doctor
            $doctor->update([
                'section_id' => $request->section_id,
                'name'       => $request->name,
            ]);
            // update appointments in the pivot table
            $doctor->appointments()->sync($request->appointments ?? []);
            // update image (use UploadTrait()) بس لو رفع صورة جديدة
            if ($request->hasFile('photo')) {
                $oldImage = $doctor->image;
                $this->verifyAndStoreImage($request, 'photo', 'doctors', 'upload_image', $doctor->id, Doctor::class);
                // نمسح الصورة القديمة بعد ما الجديدة اتحفظت
                if ($oldImage) {
                    $this->deleteAttachment('upload_image', 'doctors/' . $oldImage->file_name, $doctor->id, $oldImage->file_name, Doctor::class);
                }
            }
            DB::commit();
            flash(trans('doctors.update_success'))->success();
            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollBack();
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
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
        $user?->delete();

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
                $user?->delete();
            }
            flash(trans('doctors.delete_all_selected'))->success();
            return redirect()->back();
        }
    }

    public function update_password($request) {
        $doctor = Doctor::findOrFail($request->id);
        $doctor->user->update([
            'password' => Hash::make($request->password)
        ]);
        flash(trans('doctors.password_updated'))->success();
        return redirect()->back();
    }

    public function change_status($id) {
        DB::beginTransaction();
        try {
            $doctor = Doctor::findOrFail($id);

            // نقلب الحالة: متاح <-> غير متاح
            $doctor->update(['status' => ! $doctor->status]);

            DB::commit();
            flash(trans('doctors.change_status_success'))->success();
            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollBack();
            flash($e->getMessage())->error()->important();
            return redirect()->back();
        }
    }

}