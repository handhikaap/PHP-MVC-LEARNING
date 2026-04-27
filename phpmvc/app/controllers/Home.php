<?php

class Home extends Controller{
    public function index(){
        $data ['judul'] = "Home";
        $data ['nama'] = $this->model('User_model')->getUser();
      $this->view('template/header', $data);
      $this->view('Home/index', $data);
      $this->view('template/footer');
    }
}