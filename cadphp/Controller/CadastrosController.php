<?php

require_once(DIR . DS . "Controller" . DS . "Controller.php");
require_once(DIR . DS . "Model" . DS . "CadastrosModel.php");

class CadastrosController extends Controller{
	
	public function index($_args = []){

		//regras de negócio
		$CadastrosModel = new CadastrosModel();
		$resultado = $CadastrosModel->index();

		$this->render();

	}
	public function delete($_args = []){

		//regras de negócio
		//$PagesModel = new PagesModel();
		//$resultado = $PagesModel->index();

		$this->render();

	}
	public function edit($_args = []){

		//regras de negócio
		//$PagesModel = new PagesModel();
		//$resultado = $PagesModel->index();

		$this->render();

	}
	public function update($_args = []){

		//regras de negócio
		//$PagesModel = new PagesModel();
		//$resultado = $PagesModel->index();

		$this->render();

	}
	public function show($_args = []){

		//regras de negócio
		//$PagesModel = new PagesModel();
		//$resultado = $PagesModel->index();

		$this->render();

	}
}

