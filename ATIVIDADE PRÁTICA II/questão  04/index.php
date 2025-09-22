<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>atividade pratica</title>
</head>
<body>
    <?php
// Função para criar e somar duas matrizes 3x3
function somarMatrizes() {
    $matriz1 = [];
    $matriz2 = [];
    $resultado = [];

    // Preenchendo a primeira matriz
    echo "Preencha a primeira matriz 3x3:\n";
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            echo "Elemento [$i][$j]: ";
            $matriz1[$i][$j] = (int)fgets(STDIN);
        }
    }

    // Preenchendo a segunda matriz
    echo "Preencha a segunda matriz 3x3:\n";
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            echo "Elemento [$i][$j]: ";
            $matriz2[$i][$j] = (int)fgets(STDIN);
        }
    }

    // Somando as matrizes
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            $resultado[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];
        }
    }

    // Exibindo a matriz resultante
    echo "Matriz Resultante:\n";
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            echo $resultado[$i][$j] . " ";
        }
        echo "\n";
    }
}

// Chamada da função
somarMatrizes();
?>
</body>
</html>