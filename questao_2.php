<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 2</title>
</head>
<body>
    <h1>Questão 2</h1>
  
    <?php
        $num1 = 10;
        $num2 = 5;

        $soma = $num1+$num2;
        $sub = $num1-$num2;
        $mult = $num1*$num2;
        $div = $num1 / $num2;
    ?>

    <p><?= "Soma: $soma" ?></p>
    <p><?= "Subtracao: $sub" ?></p>
    <p><?= "Multiplicacao: $mult" ?></p>
    <?php if ($num2 != 0) : ?>
        <p><?= "Divisao: $div" ?></p>
    <?php  else : ?>
        <p>Divisao: nao e possivel dividir por zero<p>
    <?php endif; ?>
    
    <a href="questao_3.php">Questão 3</a>

</body>   
</html>