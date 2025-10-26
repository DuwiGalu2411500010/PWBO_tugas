<?php

class About extends Controller{
    public function index($nama = 'Galu', $pekerjaan = 'Programer')
    {
        $data['nama'] = $nama;
        $data['pekerjaan'] =$pekerjaan;
        $this->view('templates/header');
        $this->view('about/index', $data);
        $this->view('templates/footer');
    }

    public function page()
    {
        $data['judul'] = 'Home';
        $this->view('templates/header', $data);
        $this->view('about/page');
        $this->view('templates/footer');
    }
}