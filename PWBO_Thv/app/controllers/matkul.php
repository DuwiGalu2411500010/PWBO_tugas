<?php
class matkul extends Controller {
    public function index()
    {
        $data['judul'] = 'Daftar Matkul';
        $data['matkul'] = $this->model('Matkul_model')->getAllmatkul();
        $this->view('templates/header', $data);
        $this->view('matkul/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id)
    {
        $data['judul'] = 'Detail Matkul';
        $data['matkul'] = $this->model('Matkul_model')->getmatkulById($id);
        $this->view('templates/header', $data);
        $this->view('matkul/detail', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->model('Matkul_model')->tambahDatamatkul($_POST) > 0) {
            header('Location: ' . BASEURL . '/matkul');
            exit;
        }
    }
}
?>
