<?php
class pet{
private$conn;
private $usuario_id;
public $nome;
public $sexo;
public $raca;
public $porte;
public $fotp;
public function __construct($conn, $nome, $sexo, $porte, $raca, $usuario_id,$foto=null){
     $this->conn = $conn;
     $this->nome = $nome;
     $this->sexo = $sexo;
     $this->raca = $raca;
     $this->porte = $porte;
     $this->usuario_id = $usuario_id;
     $this->foto = $foto;
}

public function salvar(){
$sql = "INSERT INTO pets (nome, sexo,porte, raca, usuario_id, foto) VALUES (?,?,?,?,?,?)";
$stmt = $this->conn->prepare($sql);
if($stmt->execute([$this->nome, $this->sexo, $this->porte, $this->raca, $this->usuario_id, $this->foto])){   

     $this->usuario_id = $this->conn->lastInsertId();
     return $this->usuario_id;
} else{
     throw new Exception ("erro ao salvar o pet.");
}

}

}





?> 










