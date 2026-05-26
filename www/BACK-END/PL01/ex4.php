
<?php
// Inicializamos as variáveis
$resultado = "";

// Verificamos se o formulário foi submetido via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") { 
    // Capturamos os valores inseridos pelo utilizador nos inputs [1, 2]
    $a = $_POST['ladoA'];
    $b = $_POST['ladoB'];
    $c = $_POST['ladoC'];

    // 1. Verificação das condições de existência de um triângulo [3]
    // Nenhum lado pode ser 0 E um lado não pode ser maior que a soma dos outros dois
    if ($a > 0 && $b > 0 && $c > 0 && ($a < $b + $c) && ($b < $a + $c) && ($c < $a + $b)) {
        
        // 2. Classificação usando estruturas de decisão if...elseif...else [4]
        if ($a == $b && $b == $c) {
            $resultado = "Os valores formam um Triângulo Equilátero (3 lados iguais).";
        } elseif ($a == $b || $a == $c || $b == $c) {
            $resultado = "Os valores formam um Triângulo Isósceles (2 lados iguais).";
        } else {
            $resultado = "Os valores formam um Triângulo Escaleno (3 lados diferentes).";
        }
    } else {
        $resultado = "Estes valores não podem formar um triângulo válido.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h2>Classificação de Triângulos</h2>
    
    <!-- Formulário para o utilizador inserir os 3 valores [2] -->
    <form action="" method="post">
        <label>Lado A:</label>
        <input type="number" name="ladoA" step="0.1" required><br><br>
        
        <label>Lado B:</label>
        <input type="number" name="ladoB" step="0.1" required><br><br>
        
        <label>Lado C:</label>
        <input type="number" name="ladoC" step="0.1" required><br><br>
        
        <button type="submit">Verificar Triângulo</button>
    </form>

    <?php if ($resultado !== ""): ?>
        <hr>
        <h3>Resultado:</h3>
        <p><?= $resultado; ?></p>
    <?php endif; ?>
</body>
</html>