<?php
$resultado = null;
function calcularArea($radio) {
    return number_format(pi() * pow($radio, 2), 2, '.', '');
}
if(isset($_POST['radio']) && $_POST["radio"] !== "") {
    $radio = $_POST['radio'];
    $resultado= calcularArea($radio);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Laboratorio 1</title>
</head>
<body>
    <header class="topTitle">
        <div class="NumeroPrac">
            <h2>Practica 1</h2>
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
        <label>Radio:</label>
        <br><br>
        <input type="number" name="radio" id="radio" min="0">
        <br><br>
        <button type="submit">Calcular</button>
        <p id="resultado"> <?= $resultado !== null ? "El area de la circunferencia es :  ". $resultado : "" ?> </p>

    </form>
    
</body>
</html>