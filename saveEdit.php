<?php
include_once('config.php');

if(isset($_POST['update']));
{
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    $sexo = $_POST['genero'];
    $datanascimento = $_POST['datanascimento'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $endereco = $_POST['endereco'];

        $sqlUpdate = "UPDATE usuarios SET nome='$nome', senha='$senha', email='$email', telefone='$telefone', sexo='$sexo', datanascimento='$datanascimento', cidade='$cidade', estado='$estado', endereco='$endereco' 
        WHERE id='$id'";

        $result = $conexao-> query(query: $sqlUpdate);
}

    header ('location: sistema.php');


?>