<?php

class Controller{
    public function view($view, $data = []){
        require "../app/view/" . $view . ".php";
    }
    public function model($model){
         require_once __DIR__ . "/../models/" . $model . ".php";
        return new $model;
    }
}