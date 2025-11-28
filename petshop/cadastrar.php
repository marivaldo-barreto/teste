<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
include 'conexao.php';
require 'usuario.php';
require 'pet.php';
require 'service.php';
//garante que o metodo de envio e o post
if ($_SERVER['REQUEST_METHOD'] !== 'POST'){header('location: index.html');
exit;
} 
 try{
if($_POST['senha'] !== $_POST['confirmar_senha']){
  throw new Exception  ("As senhas não coincidem");
}

$usuario = new Usuario(
$conexao,
($_POST['nome_usuario']),
($_POST['endereco']),
($_POST['telefone']),
($_POST['email']),
($_POST['senha'])

);

$usuarioId = $usuario->salvar();
if (!$usuarioId){
     throw new Exception("falha ao cadastrar o usuario");
     
}

//cadastro dos pets
if (!empty($_POST['pets']) && is_array($_POST['pets'])){
$uploadservice = new cadastroservice();

foreach ($_POST['pets'] as $i=> $pet){
//validar se o pet possui os dados
$nome = ($pet['nome']??"");
$sexo = ($pet['sexo']??"");
$porte =($pet['porte']??"");
$raca = ($pet['raca']??"");


if(!$nome || !$sexo || !$porte || !$raca) continue;


//foto do pet
$foto = 'imag/pet_padrao.jpg';
if(!empty($_FILES['pet_fotos']['name'][$i]) && $_FILES['pet_fotos']['error'][$i] === UPLOAD_ERR_OK){
$foto = $uploadservice->salvarfoto($_FILES['pet_fotos'],$i) ?: $foto;

} 
// criar e salva o pet
try {
$novoPet = new Pet($conexao, $nome, $sexo, $porte, $raca, $usuarioId, $foto);
if($novoPet->salvar())
 echo " Pet salvo com sucesso";

}catch (Exception $e){
     echo "erro ao cadastrar pet" . $e->getMessage();

}


}

}
echo "cadastro realizado com susseso";
header ('Refresh: 2; URL=index.html');
exit;

 } catch (Exception $e){
     echo "Erro no cadastro" .$e->getMessage();
     
 }   



?>