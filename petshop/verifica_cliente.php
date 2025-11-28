<?php 

include 'connexao.php';

session_start();
if (!isset ($_SESSION['usuario_id'])){
$_SESSION ['mensagem'] ="faça o login";
header('Location: pagina.php');


exit();
}

echo "voce esta logado";

?>