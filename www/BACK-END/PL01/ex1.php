<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <?php 
$num1=5;
$num2=30;
$soma = $num1 + $num2;

if( $soma > 20){
$soma += 8;
}else {
    $soma =-5;
}
echo "O resultado é: " . $soma;
  ?>
     

</body>
</html>