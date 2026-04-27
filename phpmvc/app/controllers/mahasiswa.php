<?php

class mahasiswa extends Controller{
    public function index(){
        $data['judul'] = 'DAFTAR MAHASISWA';
        $data['mahasiswa'] = $this->model('mahasiswa_model')->getAllmahasiswa();
        $this->view('template/header', $data);
        $this->view('mahasiswa/index', $data);
        $this->view('template/footer');
    }
}