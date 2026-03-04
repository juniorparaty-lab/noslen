<?php

require_once(DIR . DS . "Controller" . DS . "Controller.php");
require_once(DIR . DS . "Model" . DS . "PagesModel.php");

class PagesController extends Controller {

	public function index($_args = []){

		//regras de negócio
		//$PagesModel = new PagesModel();
		//$resultado = $PagesModel->index();

		$this->render();

	}

	

}