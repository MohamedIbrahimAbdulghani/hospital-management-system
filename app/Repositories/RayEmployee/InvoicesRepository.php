<?php

namespace App\Repositories\RayEmployee;

use App\Models\Image;
use App\Models\Ray;
use App\Models\RayEmployee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoicesRepository implements InvoicesRepositoryInterface
{
    public function index()
    {
        // 0 = طلبات الأشعة تحت الإجراء
        $rays = Ray::where('case', 0)
            ->with(['patient', 'doctor', 'invoice'])
            ->latest()
            ->get();

        return view('Dashboard.RayEmployee.Invoices.index', compact('rays'));
    }

    public function completedInvoices()
    {
        // 1 = طلبات الأشعة المكتملة
        $rays = Ray::where('case', 1)
            ->with(['patient', 'doctor', 'invoice', 'employee.user', 'images'])
            ->latest()
            ->get();

        return view('Dashboard.RayEmployee.Invoices.index', [
            'rays' => $rays,
            'isCompleted' => true,
        ]);
    }

    public function edit($id)
    {
        $ray = Ray::with(['patient', 'doctor', 'images'])->findOrFail($id);

        return view('Dashboard.RayEmployee.Invoices.edit', compact('ray'));
    }

    public function update($request, $id)
    {
        DB::beginTransaction();

        try {
            $ray = Ray::findOrFail($id);
            $rayEmployee = RayEmployee::where('user_id', Auth::id())->first();

            // تحديث تقرير موظف الأشعة وتحويل الحالة إلى مكتملة (1)
            $ray->update([
                'employee_id'          => $rayEmployee?->id,
                'description_employee' => $request->description_employee,
                'case'                 => 1,
            ]);

            // حفظ صور الأشعة المرفوعة في جدول images
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    if ($photo->isValid()) {
                        $fileName = time() . '_' . $photo->getClientOriginalName();
                        $photo->storeAs('Rays', $fileName, 'upload_image');

                        Image::create([
                            'file_name'      => $fileName,
                            'imageable_id'   => $ray->id,
                            'imageable_type' => Ray::class,
                        ]);
                    }
                }
            }

            DB::commit();
            flash(__('invoices.updated'))->success();

            return redirect()->route('ray_employee.invoices.index');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
