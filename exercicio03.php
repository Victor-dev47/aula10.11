<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 03</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exercicio 03</h1>
    <form action="" method="post">
    <label for="num1">informe o numero:</label>
    <input type="number" name="num1" id="num1" required>
      <input type="submit" value="calcular">
    <br><br>


        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $num1 = $_POST['num1'];//pegar informação do formulario
            $soma = $num1 + 1;
            $subtracao= $num1- 1;
        
            echo "<h3>O Sucessor e o antecessor são: $soma e $subtracao</h3>";


        }
        ?>
        </form>


</body>
</html>