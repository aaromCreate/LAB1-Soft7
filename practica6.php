<?php
$resultado = null;
if( isset($_POST["numero1"], $_POST["numero2"], $_POST["opciones"]) && $_POST["numero1"] !== "" &&
    $_POST["numero2"] !== "" ){

    $num1 = $_POST["numero1"];
    $num2 = $_POST["numero2"];
    $op = $_POST["opciones"];
    switch($op) {
        case "+":
            $resultado = $num1 + $num2;
            break;
        case "-":
            $resultado = $num1 - $num2;
            break;
        case "*":
            $resultado = $num1 * $num2;
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style.css">
    <title>Calculator</title>
</head>

<body>
    <header class="topTitle">
        <div class="NumeroPrac">
            <h2>Practica 6</h2>
        </div>
    </header>
    <nav class="nav_option">
        <a href="practica1.php">Practica 1</a>
        <a href="practica2.php">Practica 2</a>
        <a href="index.php">Practica 3</a>
        <a href="practica4.php">Practica 4</a>
        <a href="practica5.php">Practica 5</a>
        <a href="practica6.php">Practica 6</a>
    </nav>

    <form id="form" method="POST">
        <label>Calculadora Basica:</label>
        <br><br>
        <label class="lblnumero">Numero 1</label>
        <input type="number" name="numero1" id="numero1" min="0">
        <br><br>
        <label class="lblnumero">Numero 2</label>
        <input type="number" name="numero2" id="numero2" min="0">
        <br><br>
        <select name="opciones">
            <option value="+">Suma</option>
            <option value="*">Multiplicación</option>
            <option value="-">Resta</option>
        </select>
        <br><br>
        <button type="submit">Calcular</button>
        <br><br>
        <p id="resultado"> <?= $resultado !== null ? "Resultado Final:  ". $resultado : "" ?> </p>
    </form>

</body>
</html>

