<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operador = $_POST['operador'];

    if($operador == "mais"){
        echo $num1 + $num2;
    }else if($operador == "menos"){
        echo $num1 - $num2;
    }else if($operador == "vezes"){
        echo $num1 * $num2;
    }else if($operador == "dividido"){
        echo $num1 / $num2;
    };
    echo "<br> <a href=index.php class=retornar>retornar</a>";

};
?>