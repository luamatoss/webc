<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label>Mes:</label>
        <input type="number" name="mes" required><br><br>
        <button type="submit">Verificar Mes</button>
    </form>
<?php

// Verificamos se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recebemos o número inserido e garantimos que é um inteiro
    $mes = $_POST['mes'];

    // Utilizamos o switch para avaliar o número inserido
    switch ($mes) {
        case 1:
           echo "O mês 1 corresponde a Janeiro.";
            break;
        case 2:
           echo "O mês 2 corresponde a Fevereiro.";
            break;
        case 3:
           echo "O mês 3 corresponde a Março.";
            break;
        case 4:
           echo "O mês 4 corresponde a Abril.";
            break;
        case 5:
           echo "O mês 5 corresponde a Maio.";
            break;
        case 6:
           echo "O mês 6 corresponde a Junho.";
            break;
        case 7:
           echo "O mês 7 corresponde a Julho.";
            break;
        case 8:
           echo "O mês 8 corresponde a Agosto.";
            break;
        case 9:
           echo "O mês 9 corresponde a Setembro.";
            break;
        case 10:
           echo "O mês 10 corresponde a Outubro.";
            break;
        case 11:
           echo "O mês 11 corresponde a Novembro.";
            break;
        case 12:
           echo "O mês 12 corresponde a Dezembro.";
            break;
        default:
            // O 'default' atua como um "else" final, caso nenhum dos 'cases' seja verdadeiro
           echo " Não existe mês com o número $mes. Por favor, insira um valor entre 1 e 12. ";
            break;
        }    
    }


?>
</body>
</html>