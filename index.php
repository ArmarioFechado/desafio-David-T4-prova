<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcule aqui</title>
    <style>
        body{
            background-image: 
        }
        form{
            background-color: black;
            display: flex;
            flex-direction: column;
        }
        
    </style>
</head>
<body>
    <form action="calculadora.php" method="post">
    <label for="num1"></label>
    <input type="number" name="num1">
    <label for="num2"></label>
    <input type="text" name="num2">
    <select name="operador" id="operselect">
    <option value="mais">mais</option>
    <option value="menos">menos</option>
    <option value="vezes">vezes</option>
    <option value="dividido">dividido</option>
    </select>
    <input type="submit" value="Enviar">
    </form>
    
</body>
</html>