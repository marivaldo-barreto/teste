<?php 
include 'sessao.php';
include 'conexao2.php';
if (!$id){header("Location: login.php");exit;}

$stmt = $conexao->prepare("SELECT nome, foto, raca, sexo, porte, FROM pets WHERE usuario_id=?");
$stmt->bind_param("i",$id);
$stmt









?>