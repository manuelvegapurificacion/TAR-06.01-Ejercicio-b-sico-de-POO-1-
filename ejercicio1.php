<?php
    require 'clasesMetodos3.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio básico de POO - Resultado</title>
    </head>
    <body>
        <p>
            El resultado es 
            <?php
                $numeros = new Calculadora($_GET["num1"], $_GET["num2"]);
                $operador = $_GET["operador"];
                switch ($operador){
                    case "suma":
                        echo ($numeros->suma());
                        break;
                    case "resta":
                        echo ($numeros->resta());
                        break;
                    case "multiplicacion":
                        echo ($numeros->multiplicacion());
                        break;
                    case "division":
                        echo ($numeros->division());
                        break;
                    default:
                        echo ("ERROR");
                }
            ?>
        </p>
    </body>
</html>