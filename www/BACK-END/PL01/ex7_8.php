<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
// 1. Criamos a lista com os 20 valores
$valores = [12, 15, 20, 8, 4, 19, 22, 10, 5, 30, 14, 18, 7, 25, 11, 9, 16, 21, 3, 27];

// 2. Usamos a função do PHP que soma tudo automaticamente
$soma = array_sum($valores);

// 3. Calculamos a média (Soma a dividir por 20)
$media = $soma / 20;

// 4. Mostramos o resultado no ecrã
echo "<p>A média aritmética é: $media</p>";

if ($media > 8) {
        // Atribuímos o valor exato de 10 à variável
        $media = 10; 
        echo "<p>A média era maior que 8, por isso o novo valor atribuído é: <strong>$media</strong></p>";
    }
    ?>
</body>
</html>