<?php


include_once('config.php');

if (!empty($_GET['cod'])) {

    $cod = $_GET['cod'];

    $sqlSelect = "SELECT * FROM produtos WHERE cod=$cod";

    $result = $conexao->query($sqlSelect);

    if ($result->num_rows > 0) {
        while ($user_data = mysqli_fetch_assoc($result)) {
            $tipo = $user_data['tipo'];
            $preco = $user_data['preco'];
            $fornecedor = $user_data['fornecedor'];
            $cor = $user_data['cor'];
            $marca = $user_data['marca'];
            $tamanho = $user_data['tamanho'];
        }
       
    } else {
        header('Location: produtos.php');
    }
}
else
{
    header('Location: produtos.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <style>
     body{
        font-family: Arial, Helvetica, sans-serif;  
        background-image: linear-gradient(0.25turn,  #ebf8e1, #f9932c);       


     }
    .box{
        color: white;
       position: absolute;
       top: 50%;
       left: 50%;
       transform: translate(-50%,-50%);
       background-color: rgba(0, 0, 0, 0.9);
       padding: 15px;
       border-radius: 15px;
       
       
    }
    fieldset{

    border: 3px solid #f9932c;

    }
    legend{

    border: 1px solid #f9932c;
    padding: 10px;
    text-align: center;
    background-color: #f9932c;
    border-radius: 8px;
    


    }
    .inputBox{
 
     position: relative;

    }
    .inputUser{

        background: none;
        border: none;
        border-bottom: 1px solid white;
        outline: none;
        color: white;
        font-size: 15px;
        letter-spacing: 2px;
    }
    .labelInput{

        position: absolute;
        top: 0px;
        left: 0px;
        pointer-events: none;
        transition: .5s;

    }
    .inputUser:focus ~ .labelInput,
    .inputUser:valid ~ .labelInput{
        top: -20px;
        font-size: 12px;
        color: #ebf8e1;


    }
    #submit{

       background-image:linear-gradient(0.25turn,  #ebf8e1, #f9932c);       

       width: 100%;
       border: none;
       padding: 15px;
       color: white;
       font-size: 15px;
       cursor: pointer;
       border-radius: 10px;

    }
    #submit:hover{
       background-image:linear-gradient(0.25turn,  #ebf8e1,c);       

    }
    .span-required{
        font-size: 12px;
        margin: 3px 0 0 1px;
        color: #ebf8e1;
        display: none;
    }
    </style>
</head>
<body>
    <a href="produtos.php">Voltar</a>
    <div class="box">
        <form id="form" action="cadastro_produtos.php" method="POST" >
            
            <fieldset>
                <legend><b>Cadastro</b></legend>
                <br>
                <p>Tipo de Roupa</p>
                <input type="radio" id="camisa" name="tipo" value="camisa" <?php echo($tipo == 'camisa') ? 'checked' : '' ?>  required>
                <label for="camisa">Camisa</label>
                <input type="radio" id="calca" name="tipo" value="calca" <?php echo($tipo == 'calca') ? 'checked' : '' ?> required>
                <label for="calca">Calça</label>
                <input type="radio" id="tenis" name="tipo" value="tenis" <?php echo($tipo == 'tenis') ? 'checked' : '' ?> required>
                <label for="tenis">Tenis</label>
                <br><br>
                <div class="inputBox">
                    <input type="text" name="preco" id="preco" class="inputUser requirede" oninput="mainPasswordValidate()" value="<?php echo $preco ?>"  required>
                    <label for="preco"  class="labelInput">Preço</label>

                </div>
                <br><br>
                <div class="inputBox">
                    <input type="text" name="fornecedor" id="fornecedor" class="inputUser requirede" oninput="emailValidate()" value="<?php echo $preco ?>" required>
                    <label for="fornecedor" class="labelInput">Fornecedor</label>
                </div>
                <p>Cor</p>
                <input type="radio" id="vermelho" name="cor" value="vermelho" <?php echo($cor == 'vermelho') ? 'checked' : '' ?> required>
                <label for="vermelho">Vermelho</label>
                <br>
                <input type="radio" id="azul" name="cor" value="azul" <?php echo($cor == 'azul') ? 'checked' : '' ?> required>
                <label for="azul">Azul</label>
                <br>
                <input type="radio" id="amarelo" name="cor" value="amarelo" <?php echo($cor == 'amarelo') ? 'checked' : '' ?> required>
                <label for="amarelo">Amarelo</label>
                <br><br><br>
                <div class="inputBox">
                    <input type="text" name="marca" id="marca" class="inputUser requirede" oninput="cityValidate()" value="<?php echo $marca ?>" required>
                    <label for="marca"  class="labelInput">Marca</label>

                </div>
                <br><br>
                <p>Tamanho</p>
                <input type="radio" id="p" name="tamanho" value="p" <?php echo($tamanho == 'p') ? 'checked' : '' ?> required>
                <label for="p">P</label>
                <input type="radio" id="m" name="tamanho" value="m" <?php echo($tamanho == 'm') ? 'checked' : '' ?> required>
                <label for="m">M</label>
                <input type="radio" id="g" name="tamanho" value="g" <?php echo($tamanho == 'g') ? 'checked' : '' ?> required>
                <label for="g">G</label>
                <br><br>
                <input type="submit" name="submit" id="submit">
                <input type="hidden" name="cod" value="<?php echo $cod; ?>">

                 



            </fieldset>            
  


        </form>



    </div>
</body>
</html>