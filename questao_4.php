<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 4</title>
</head>
<body>
    <?php
       $idade = 58;

       if($idade < 18){
            $mensagem = "A pessoa é menor de idade.";
       } else if($idade < 59) {
            $mensagem = "A pessoa já é adulta.";
       } else {
            $mensagem = "A pessoa já é idosa.";
       }
    ?>
    <p><?= $mensagem ?></p>
    <a href="questao_5.php">Questão 5</a>
</body>
</html>