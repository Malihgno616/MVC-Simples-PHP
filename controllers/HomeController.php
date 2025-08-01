<?php 

namespace Controller;

use Controller\BaseController;

class HomeController extends BaseController{
  public function index()
  {
      $message = "MVC simples sem nenhum model";
      $this->render('home', ['message' => $message]);
  }
}