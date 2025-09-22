<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>atividade pratica </title>
</head>
<body>
    <?php
function calcularAreaQuadrado($lado) {
    return $lado * $lado;
}

$lado = floatval(readline("Digite o lado do quadrado: "));
$areaQuadrado = calcularAreaQuadrado($lado);
echo "A área do quadrado é: " . $areaQuadrado . "\n";
?>
</body>
</html>