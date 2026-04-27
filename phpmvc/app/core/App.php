<?php

class App{
    protected $controller = 'Home';
    protected $Method = 'index';
    protected $params = [];
    public function __construct(){
        $url = $this->parseURL();
        // jika controller ada jalankan file berikut
        if(file_exists('../app/controllers/'.$url[0].'.php')){
            $this->controller = $url[0]; 
            unset($url[0]);
        }
        // untuk merequire si class nya ambil class
        require "../app/controllers/".$this->controller.".php";
        $this->controller = new $this->controller;
        if(isset($url[1])){
            if(method_exists($this->controller,$url[1])){
                $this->Method = $url[1];
                unset($url[1]);
            }
        }
        // parameter terakhir
        if(!empty($url)){
            $this->params = array_values($url);
           
        }

        // jalankan controller dan method, serta kirimkan params jika ada
        call_user_func_array([$this->controller,$this->Method],$this->params);

    }

    public function parseURL(){
        if(isset($_GET['url'])){
            $url= rtrim($_GET['url'],'/');
            $url= filter_var($url,FILTER_SANITIZE_URL);
            $url= explode('/',$url);
          return $url;
        }
          return [];
    }
}