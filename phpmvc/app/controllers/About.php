<?php

class About extends Controller{
      public function index($nama = 'handhika', $pekerjaan = "mahasiswa", $umur = 19){
       $data = ['nama'=> $nama , 'pekerjaan' => $pekerjaan , 'umur' => $umur];
       $data ['judul'] = "About/Index";
       $this->view('template/header', $data); 
       $this->view('About/index', $data);
       $this->view('template/footer'); 
    }
    public function page(){
          $data ['judul'] = 'About/Page';
         $this->view('template/header',$data); 
        $this->view('About/Page');
         $this->view('template/footer'); 
    }
}