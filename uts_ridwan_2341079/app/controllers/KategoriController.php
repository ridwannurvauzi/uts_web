<?php
require_once '../app/models/Kategori.php';

class KategoriController extends Controller {
    public function index() {
        $model = new Kategori();
        $data['kategori'] = $model->getAll();
        $this->view('kategori/index', $data);
    }
}