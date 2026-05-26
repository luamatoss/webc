<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
// 1. Inserir os dados diretamente (pode alterar para testar)
$nome_carro = "Renault Clio";
$preco_fabrica = 10000;

// 2. Calcular as percentagens
$impostos = $preco_fabrica * 0.45;    // 45% do preço de fábrica
$revendedor = $preco_fabrica * 0.28;  // 28% do preço de fábrica

// 3. Calcular o preço total
$preco_final = $preco_fabrica + $impostos + $revendedor;

// 4. Imprimir o resultado no ecrã
echo "Automóvel: " . $nome_carro . "<br>";
echo "Preço Final a pagar: " . $preco_final . " €";
?>
</body>
</html>