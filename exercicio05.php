<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 05</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exercicio 05</h1>
    <form action="" method="post">
    <label for="num1">Numero 1:</label>
    <input type="number" name="num1" id="num1" required>
    <br><br>
    <input type="submit" value="mostrar">

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST['num1'];//pegar informação do formulario
       
         $divisao = $num1 / 3;


        echo "<h3>O Resultado da terça parte é:$divisao</h3>";


    }
    ?>
    </form>


</body>
</html>