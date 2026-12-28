<?php


namespace App\Repositories\Finances;

interface ReceiptRepositoryInterface {
    public function index();
    public function create();
    public function show($id);
    public function store($request);
    public function edit($id);
    public function update($request);
    public function destroy($id);
}