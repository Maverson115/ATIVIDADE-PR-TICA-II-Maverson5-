<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>atividade pratica </title>
</head>
<body>
   <?php
function celsiusParaFahrenheit($celsius) {
    return ($celsius * 9/5) + 32;
}

function fahrenheitParaCelsius($fahrenheit) {
    return ($fahrenheit - 32) * 5/9;
}

$temperatura = readline("Digite a temperatura: ");
$escala = readline("Digite a escala (C para Celsius ou F para Fahrenheit): ");

if (strtoupper($escala) == 'C') {
    $resultado = celsiusParaFahrenheit($temperatura);
    echo "$temperatura °C é igual a $resultado °F\n";
} elseif (strtoupper($escala) == 'F') {
    $resultado = fahrenheitParaCelsius($temperatura);
    echo "$temperatura °F é igual a $resultado °C\n";
} else {
    echo "Escala inválida. Por favor, use 'C' ou 'F'.\n";
}
?> 
</body>
</html>