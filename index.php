<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);
echo $variableNonDefinie;
?>

<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        

  function addition( $o,  $d)  {
       return $o + $d;
}

function division( $o,  $d) {
    if ($d === 0) {
        throw new Exception("Division par zéro interdite");
    }
    return $o / $d;
}

try {
    echo division(10, 2);
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}

 echo addition(4, 6);
 
  require __DIR__ .  '/Utils.php';
  echo bonjour("Étudiant");
  
  spl_autoload_register(function ($class) {
    require __DIR__ . '/src/' . $class . '.php';

});

$p = new Personne();
echo $p->saluer();
  
        ?>
        
        
        
    </body>
</html>
