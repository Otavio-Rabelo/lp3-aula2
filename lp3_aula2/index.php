<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LP3_Aula 2</title>
</head>
<body>
   <h1>LP3 Aula 2</h1>
   <?php
   $xuxu=5;
   echo "Isso é um texto $xuxu <br>";
   echo '$xuxu <br>';
   echo 4 . "<br>";
   echo $xuxu;
   ?>

   <h3>Lista</h3>
   <ul>
    <?php 
        if($xuxu % 2 == 0){
            $resp = "par";
        } else {
            $resp = "impar";
        }

    ?>

    <li>A variável Xuxu é <?php echo $resp; ?> </li>

     <?php if($xuxu % 2 == 0) { ?>

    <li>A variável Xuxu é par </li>
        
    <?php } else { ?>

    <li>A variável Xuxu é ímpar </li>
    <?php } ?>

   </ul>

</body>
</html>