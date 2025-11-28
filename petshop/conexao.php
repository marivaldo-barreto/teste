<?php 
try {
    $conexao = new PDO("mysql: host=localhost; dbname=pet","root","");
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO:: ERRMODE_EXCEPTION);
}catch (PDOexpetion $e){
     echo "erro de conexão:" . $e->getmesssage();
     die();
}

?>