<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 5</title>
</head>
<body>
    <?php
       $nomes = array("Emilly","Pâmela","Maria","Sara","Emanueli");
    ?>
    <ul>
        <?php 
            foreach ($nomes as $nome) {
                echo "<li>$nome</li>";
            }
        ?>
    </ul>

    <a href="questao_6.php">Questão 6</a>
</body>
</html>