<?php


require_once(DIR . DS . "Model" . DS . "Model.php");


class CadastrosModel extends Model{

	public function index(){
		
		$this->conexao();
		/*$pdo = $this->conexao;
		$stmt = $pdo->query("SELECT * FROM materiais ORDER BY id ASC");

		$materiais = [];

		while($material = $stmt->fetch(PDO::FETCH_ASSOC)){
			$materiais[] = $material;
		}

		return $materiais;*/
	}

	public function update(){
		$this->conexao();
		//return ["Abril", "Maio", "Junho"];
	}

	public function delete(){
		$this->conexao();
		//return ["Julho", "Agosto", "Setembro"];
	}

	public function show($id){
		$this->conexao();
		/*$pdo = $this->conexao;
		$stmt = $pdo->query("SELECT * FROM materiais WHERE id='$id'");

		$material = $stmt->fetch(PDO::FETCH_ASSOC);
		return $material;*/
	}
	

}