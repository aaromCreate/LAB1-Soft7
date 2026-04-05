<?php
$resultado = null;
function convertirPulgada($inch) {
    return $inch *2.54;
}
if(isset($_POST["inch"])){
    $inch = (float) $_POST['inch'];
    $resultado = convertirPulgada($inch);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style.css">
    <title>Laboratorio 1</title>
</head>
<body>
    <header class="topTitle">
        <div class="NumeroPrac">
            <h2>Practica 2</h2>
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
        <label>Pulgadas:</label>
        <br><br>
        <input type="number" name="inch" id="inch" min="0">
        <br><br>
        <button type="submit">Calcular</button>
    <p id="resultado"> <?= $resultado !== null ? "Total de centimetros:  ". $resultado : "" ?> </p>
    </form>


</body>
</html>
