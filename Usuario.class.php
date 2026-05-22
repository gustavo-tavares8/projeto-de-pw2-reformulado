<?php
class Usuario{
    private $id;
    private $email;
    private $nome;
    private $senha;
    private $pdo;

    public function conecta(){
        $dns = "mysql:dbname=usuariomtec;host=localhost";
        $user = "root";
        $pass = "";

        try {
            $this->pdo = new PDO($dns, $user, $pass);
            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }

    public function inserirUsuario($nome,$email,$senha){
        $sql = "INSERT INTO usuario SET nome = :n, email = :e, senha = :s";
        $stmt = $this->pdo->prepare($sql);
        $stmt-> bindValue(":n",$nome);
        $stmt-> bindValue(":e",$email);
        $stmt-> bindValue(":s",$senha);
        return $stmt-> execute();
    }
    public function alterarUsuario($nome,$email,$senha,$id){
        $sql = "UPDATE usuario SET nome = :n, email = :e, senha = :s WHERE id = :i";
        $stmt = $this->pdo->prepare($sql);
        $stmt-> bindValue(":n",$nome);
        $stmt-> bindValue(":e",$email);
        $stmt-> bindValue(":s",$senha);
        $stmt-> bindValue(":i",$id);
        return $stmt-> execute();
    }
}