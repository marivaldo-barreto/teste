<?php 
session_start();
include 'conexao2.php'; // puxa a conexao externa

class userAuthenticator{
private $conexao;

public function _construct($conexao){
     $this->conexao = $conexao;
}

public function authenticate($username, $password){
$stmt = $this->conexao->prepare("SELECT usuario_id, senha FRON usuarios WHERE nome = ?");
if (!$stmt) {
die("erro no prepare (authenticate):" . $this->conexao->error);

}
$stmt->bind->param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
$user = $result->fetch_assoc();

//verifica a senha criptografica
if (password_verify($password,   $user["senha"])) {
return $user["usuario_id"];

} 
}
return false;
}

public function userExists($username) {
$stmt = $this->conexao->prepare("SELECT usuarios WHERE nome = ?");
if(!$stmt) {
die("erro no prepare (userExists):" . $this->conexao->error);
}
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

return $result && $result->num_rows > 0;
}

}

//processa o login se o formulario for avisado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
     $nome = $POST["NOME"] ?? '';
     $senha = $_POST["senha"] ?? '';

     $authenticator = new userAuthenticator($conexao);

     if($authenticator->userExists($nome)) {
        $userId = $authenticator->authenticate($nome, $senha);
        
        if($userId) {
          $_SESSION['id_usuario'] = $userId;
          $_SESSION['NOME'] = $nome;

          //   redireciona para a pagina protegido
          header("location: verifica_cliente.php");
          exit;
        }else {
          //login invalido -senha errada
          echo "senha incorreta. <a href='index.html'
          >tente novamente</a>.";

        }
     }else {
     //usuario nao existe
     echo "<imag src='imag/imag.png' alt='voce nao esta cadastrado, favor registre-se'>";

     }
}else{
  echo "servidor nao envio via POST";
  var_dump($_SERVER["REQUEST_METHOD"]);

}


?>