<?php
require_once '../app/models/Transaksi.php';

class TransaksiController extends Controller {
    public function index() {
        $model = new Transaksi();
        $data['transaksi'] = $model->getAll();
        $this->view('transaksi/index', $data);
    }
}