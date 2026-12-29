<?php


namespace App\Repositories\Admin\Services;

use App\Models\Service;

class ServicesRepository  implements ServicesRepositoryInterface {
    public function index() {
        $services = Service::all();
        return view('Dashboard.Admin.Services.Single_Service.index', compact('services'));
    }

    public function create() {

    }

    public function store($request) {
        try {
            $service = new Service();
            $service->name = $request->name;
            $service->description = $request->description;
            $service->price = $request->price;
            $service->status = 1;
            $service->save();

            flash(trans('services.add_success'))->success();
            return redirect()->back();

        } catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }

    public function edit($id) {

    }

    public function update($request, $id) {
        try {
            $service = Service::findOrFail($request->id);
            $service->name = $request->name;
            $service->description = $request->description;
            $service->price = $request->price;
            $service->status = $request->status;
            $service->save();

            flash(trans('services.update_success'))->success();
            return redirect()->back();

        } catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }

    public function destroy($request) {
        try {
            $service = Service::findOrFail($request->id);
            $service->delete();

            flash(trans('services.delete_service_message'))->success();
            return redirect()->back();

        } catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }
}