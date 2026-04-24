<?php
require_once '../app/models/Supplier.php';

class SupplierController extends Controller {
    public function index() {
        $model = new Supplier();
        $data['supplier'] = $model->getAll();
        $this->view('supplier/index', $data);
    }
}