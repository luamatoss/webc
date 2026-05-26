<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

$n1 = 20; 
$n2 = 21;
$n3 = 19;

if ($n1 > $n2 && $n1 > $n3) {
        if ($n2 > $n3) {
            $resultado_ordem = "$n1,  $n2,  $n3";
        } else {
            $resultado_ordem = "$n1, $n3, $n2";
        }
    } else if ($n2 > $n1 && $n2 > $n3) {
        if ($n1 > $n3) {
            $resultado_ordem = "$n2, $n1, $n3";
        } else {
            $resultado_ordem = "$n2, $n3,  $n1";
        }
    } else {
        if ($n1 > $n2) {
            $resultado_ordem = "$n3, $n1, $n2";
        } else {
            $resultado_ordem = "$n3, $n2, $n1";
        }
    }
    echo "O resultado é: " . $resultado_ordem;
?>
</body>
</html>