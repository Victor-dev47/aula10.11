<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 01</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exercicio 01</h1>
    <form action="" method="post">
    <label for="num1">Numero 1:</label>
    <input type="number" name="num1" id="num1" required>
    <br><br>
    <label for="num2">Numero 2:</label>
    <input type="number" name="num2" id="num2" required>
    <input type="submit" value="mostrar">
    <br><br>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST['num1'];//pegar informação do formulario
        $num2 = $_POST['num2'];
         $soma = $num1 + $num2;
         $subtracao = $num1 - $num2;
         $multiplicacao = $num1 * $num2;
         $divisao = $num1 / $num2;


        echo "<h3>O Resultado dos numeros digitados foram $num1 e $num2: adição = $soma, subtração = $subtracao, divisão= $divisao, multiplicação= $multiplicacao</h3>";


    }
    ?>
    </form>


</body>
</html>