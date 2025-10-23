<?php

    if(!empty($_GET['cod']))
    {
        include_once('config.php');

        $cod = $_GET['cod'];

        $sqlSelect = "SELECT *  FROM produtos WHERE cod=$cod";

        $result = $conexao->query($sqlSelect);

        if($result->num_rows > 0)
        {
            $sqlDelete = "DELETE FROM produtos WHERE cod=$cod";
            $resultDelete = $conexao->query($sqlDelete);
        }
    }
    header('Location: produtos.php');
   
?>