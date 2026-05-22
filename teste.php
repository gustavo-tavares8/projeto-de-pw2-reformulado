<?php
require "Usuario.class.php";

$usuario = new Usuario();
$conn = $usuario->conecta();
if( $conn ){
    $user = $usuario->alterarUsuario("Fabio claret", "fabio@gmail.com", "123",1);
    $user = $usuario->alterarUsuario("Gustavo", "gustavophp22@gmail.com", "333");
    if ($user){
        echo "Usuario inserido com sucesso";
    }else{
        echo "Erro ao inserir user";
    }
    echo "<h1>Conectado ao banco de dados!";
} else {
    echo "<h1>Banco indisponivel. Tente mais tarde";
}
