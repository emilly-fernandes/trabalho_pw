<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 3</title>
</head>
<body>
    <h1>Questão 3</h1>
   
   <?php
        $numero = 11;

        if ($numero % 2 == 0) {
            $resultado = "par";
        } else {
            $resultado = "impar";
        }
      
    ?>

    <p><?= "O número é $resultado " ?></p>
    <a href="questao_4.php">Questão 4</a>
</body>