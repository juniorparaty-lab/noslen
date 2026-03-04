<?php

//instanciar o PDO

class Model {

	private $host = "localhost";
	private $username = "root";
	private $password = "123";
	private $database = "mvc_crud";

	protected $conexao = null;

	
	protected function conexao() {

		try {

			$pdo = new PDO("mysql:host={$this->host};dbname={$this->database}", $this->username, $this->password);
			$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

			$this->conexao = $pdo;
			echo "<br>Conexão bem sucedida com a base de dados aulamvc<br>";


		} catch (PDOException $e) {

			die("Erro na conexão: " . $e->getMessage());

		} 
	}

	public function __destruct() {

		// Fechando a conexão
		$pdo = null; 
		echo "<br>Finaliza a conexão<br>";
	}

}