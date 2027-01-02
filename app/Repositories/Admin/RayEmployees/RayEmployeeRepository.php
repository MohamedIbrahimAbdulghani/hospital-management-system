<?php

namespace App\Repositories\Admin\RayEmployees;

use App\Models\Ray;
use App\Models\RayEmployee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RayEmployeeRepository implements RayEmployeeRepositoryInterface
{
    public function index()
    {
        $ray_employees = RayEmployee::with('user')->latest()->get();

        return view('Dashboard.Admin.RayEmployees.index', compact('ray_employees'));
    }

    public function store($request)
    {
        DB::beginTransaction();

        try {
            // إنشاء حساب الدخول في جدول users بدور ray_employee
            $user = User::create([
                'name'                 => $request->name,
                'email'                => $request->email,
                'password'             => Hash::make($request->password),
                'role'                 => 'ray_employee',
                'status'               => true,
                'must_change_password' => false,
            ]);

            // إنشاء ملف موظف الأشعة
            RayEmployee::create([
                'user_id' => $user->id,
                'status'  => true,
            ]);

            DB::commit();
            flash(__('invoices.saved'))->success();

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update($request, $id)
    {
        DB::beginTransaction();

        try {
            $ray_employee = RayEmployee::findOrFail($id);

            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
            ];

            // الباسورد بيتعدل بس لو اتكتب
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $ray_employee->user->update($userData);

            DB::commit();
            flash(__('invoices.updated'))->success();

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            // حذف المستخدم بيمسح موظف الأشعة تلقائياً (cascade)
            RayEmployee::findOrFail($id)->user->delete();

            flash(__('invoices.deleted'))->success();

            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function rays()
    {
        $rays = Ray::with(['patient', 'doctor', 'invoice'])
            ->latest()
            ->get();

        return view('Dashboard.Admin.RayEmployees.rays', compact('rays'));
    }
}
