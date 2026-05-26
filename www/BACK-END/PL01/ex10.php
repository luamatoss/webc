<?php
// Inicialização de variáveis
$media = null;
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") { 
    // Capturamos a string inserida e a transformamos num array
    // Nota: 'explode' é a função padrão para separar strings por um delimitador
    $input = $_POST['conjunto_numeros'];
    $numeros = explode(",", $input); 

    $soma = 0;
    $contador = 0;

    // Percorremos o conjunto de números inseridos (Ciclo foreach - Fonte [3])
    foreach ($numeros as $n) {
        $n = (int)trim($n); // Conversão para inteiro (Type casting - Fonte [4])

        // Verificamos se o valor é maior que 4 (Estrutura de decisão - Fonte [4])
        if ($n > 4) {
            $soma += $n; // Somamos o valor (Operadores - Fonte [4])
            $contador++; // Incrementamos a contagem para a média
        }
    }

    // Cálculo da média (Divisão - Fonte [4])
    if ($contador > 0) {
        $media = $soma / $contador;
    } else {
        $mensagem = "Nenhum valor maior que 4 foi inserido.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <title>Exercício 10 - Média de Valores</title>
</head>
<body>
    <h2>Cálculo de Média (Valores > 4)</h2>
    
    <form action="" method="post">
        <label>Insira os números separados por vírgula (ex: 2, 5, 8, 3):</label><br>
        <input type="text" name="conjunto_numeros" required style="width: 300px;">
        <button type="submit">Calcular Média</button>
    </form>

    <hr>

    <?php if ($media !== null): ?>
        <p>A média dos valores maiores que 4 é: <strong><?= $media; ?></strong></p>
     <?php elseif ($mensagem !== ""):  ?>
        <p style="color: red;"><?= $mensagem; ?></p>
      <?php endif;?>
</body>
</html>