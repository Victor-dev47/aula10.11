<?php
echo "<h1>Calculos Matemáticos</h1>";
$base = 5;
$expoente = 3;
$angulo = 45;
$num = 7.8;
$negativo = -8.4;

//função ABS - retorna o valor absoluto
echo"abs ($negativo) = " . abs($negativo). "<br><br>";
//potencia
echo"pow ($base,$expoente) = " . pow($base, $expoente). "<br><br>";
//raiz quadrada
echo"sqrt ($81) = " . sqrt(81). "<br><br>";
//funções de arredondamento
echo"<h3>Arredondamento</h3>";
echo "ceil($num)= ".ceil($num)."(para cima) <br>"; //arredonda para cima
echo "floor($num)= ".floor($num)."(para baixo) <br>";
echo "round($num)= ".round($num)."(mais proximo) <br>";
// função numero aleatório
echo "rand(1,100)= ".rand(1,100)."<br><br>";




?>