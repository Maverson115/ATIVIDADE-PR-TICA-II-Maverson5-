<?php

?><!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title> atividade pratica </title>
</head>
<body>
<?php
// Questão 1
?php
// Solicita ao usuário que insira 5 frutas
$frutas = array();
for ($i = 0; $i < 5; $i++) {
    $fruta = readline("Digite a fruta " . ($i + 1) . ": ");
    $frutas[] = $fruta;
}

// Ordena o array em ordem alfabética
sort($frutas);

// Exibe as frutas em ordem alfabética
echo "Frutas em ordem alfabética:\n";
foreach ($frutas as $fruta) {
    echo $fruta . "\n";
}
?>
</body>
</html>
