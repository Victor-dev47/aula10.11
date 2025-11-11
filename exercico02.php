!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 02</title>
</head>
<body>
    <h1>Exercicio 02</h1>
    <form action="" method="post">
    <label for="num1"> informe seu Salario:</label>
    <input type="number" name="num1" id="num1" required>
    <br><br>
    <input type="submit" value="calcular">

    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST['num1'];//pegar informação do formulario
       $multiplicacao = $num1 *30/100 + $num1;
        echo "<h3>valor do salario + 30%: $multiplicacao</h3>";
       
    }
    ?>
    </form>


</body>
</html>