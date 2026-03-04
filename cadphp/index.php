<?php

ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);

	// permite que a aplicação abra sessões ou não de usuários
	session_start();

	// aqui defino se aceita acesso externo ou não
	header("Access-Control-Allow-Origin: *");
	header("Access-Control-Allow-Methods: PUT, GET, POST");
	header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");

	// para contantes sempre todas as letras serão maiúsculas
	define("DS", DIRECTORY_SEPARATOR);
	define("DIR", __DIR__);

	// elimina a barra "/" do final da requisição caso o usuário digite
	$base_url = rtrim($_SERVER["REQUEST_URI"], "/");
	$base_url = ltrim($_SERVER["REQUEST_URI"], "/");


	$base_url = explode("/", $base_url);


	$controller = "PagesController";
	$method = "index";

	//aqui estou tentando entender se chamo a classe padão ou não
	if(is_array($base_url) && $base_url[0] != ""){

		(isset($base_url[0]) && strtolower($base_url[0]) == "pages") ? $controller = ucfirst("pages") . "Controller" : $controller = ucfirst($base_url[0]) . "Controller";
		(isset($base_url[1])) ? $method = $base_url[1] : $method = "index";

		unset($base_url[0]);
		unset($base_url[1]);
		$base_url = array_values($base_url);

		$viewName = strtolower(str_replace("Controller", "", $controller));

		define("VIEW", DIR . DS . "Views" . DS . $viewName . DS . $method.".phtml");

	

		$ControllerDefault = DIR . DS . "Controller" . DS . "$controller.php";

		

		if(file_exists($ControllerDefault)){

			require_once $ControllerDefault;
			$control = new $controller();

			if (class_exists($controller)) {
			    if (method_exists($controller, $method)) {
			        $control->$method($base_url);
			        die();
			    } else {
			        //caso o arquivo não existir
					$ControllerDefault = DIR . DS . "Error" . DS . "ErrorController.php";
					require_once $ControllerDefault;
					$controller = new ErrorController();
					$controller->notfound();
					die;
			    }
			}

		} else {
			//caso o arquivo não existir
			$ControllerDefault = DIR . DS . "Error" . DS . "ErrorController.php";
			require_once $ControllerDefault;
			$controller = new ErrorController();
			$controller->notfound();
			die;
		}


	} else {

		$viewName = strtolower(str_replace("Controller", "", $controller));

		define("VIEW", DIR . DS . "Views" . DS . $viewName . DS . $method.".phtml");

		

		$ControllerDefault = DIR . DS . "Controller" . DS . "PagesController.php";


		require_once $ControllerDefault;
		$controller = new $controller();
		$controller->$method();
	}

	die;
