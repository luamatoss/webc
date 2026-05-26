<?php
/*
if(isset($_GET['p'])){
    $p = $_GET['p']; 
    include("pages/$p.php");
}else {
     include("pages/inicio.php");
}*/
/*$p = isset($_GET['p']) ? $_GET['p'] : '404';

include("pages/$p.php");*/

/*if(isset($_GET['p']) && file_exists("pages/{$_get['p']}.php")){
     include("pages/{$_get['p']}.php");
}else if (isset($_GET['p'])){
     include("pages/404.php");
     }else {
          include("pages/inicio.php");
     }*/

          $p = $_GET['p'] ?? 'inicio';
          //echo $p
    if ( file_exists("pages/$p.php")){
     include("pages/$p.php");
    }else {
     include("pages/404.php");
    }
    ?>