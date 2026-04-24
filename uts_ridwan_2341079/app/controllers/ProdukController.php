<?php
require_once '../app/models/Produk.php';

class ProdukController extends Controller {
    public function index() {
        $model = new Produk();
        $data['produk'] = $model->getAll();
        $this->view('produk/index', $data);
    }
}