<?php

namespace App\Repositories\Admin\Sections;

interface SectionRepositoryInterface {
    public function index();
    public function show($id);
    public function store($request);
    public function update($request);
    public function destroy($request);
}
