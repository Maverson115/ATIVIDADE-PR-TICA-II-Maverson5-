<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade pratica</title>
</head>
<body>
    <?php
// Inicializa o array principal
$numeros = [];

// Solicita ao usuário para digitar 10 números
for ($i = 0; $i < 10; $i++) {
    $numero = (int)readline("Digite o número " . ($i + 1) . ": ");
    $numeros[] = $numero;
}

// Inicializa os arrays para pares e ímpares
$pares = [];
$impares = [];

// Separa os números em pares e ímpares
foreach ($numeros as $num) {
    if ($num % 2 == 0) {
        $pares[] = $num;
    } else {
        $impares[] = $num;
    }
}

// Exibe os resultados
echo "Números Pares: " . implode(", ", $pares) . PHP_EOL;
echo "Números Ímpares: " . implode(", ", $impares) . PHP_EOL;
?>

</body>
</html>