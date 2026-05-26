<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

$num = 20; 

if($num % 10 == 0){
    echo "O número $num é divisível por 10.";
} else if ($num % 5 == 0) {
    echo "O número $num é divisível por 5.";
} else if ($num % 2 == 0) {
    echo "O número $num é divisível por 2.";
} else {
    echo "O número $num não é divisível por 10, 5 ou 2.";
}
?>

</body>
</html>