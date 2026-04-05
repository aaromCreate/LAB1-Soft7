<?PHP
$resultado1= null;
$resultado2 = null;
if (isset($_POST["edad"]) && isset($_POST["nombre"]) && $_POST["nombre"] !== ""
&& $_POST["edad"] !== "") {
    

    $nombre = strtolower(trim($_POST['nombre']));
    $limpio = preg_replace("/[^\p{L} ]/u", "", $nombre);
    $resultado1 = "El nombre es: " . $limpio . "<br>";
    
    $edad =preg_replace("/[^0-9]/", "", $_POST["edad"]);
    if($edad >= 18){
    $resultado2 = "usted puede votar en las próximas elecciones 2028";
    }else 
    $resultado2 =  "Usted no es mayor de edad";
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
            <h2>Practica 5</h2>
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

    <form id="form" method="post">
        <div>Ingrese su nombre:</div>
        <input type="text" name="nombre" id="nombre">
        <br><br>
        <div>Ingrese su edad:</div>
        <input type="text" name="edad" id="edad">
        <br><br>
        <button type="submit">Confirmar</button>
        <p id="resultado"> <?= $resultado1 !== null ? $resultado1 : "" ?> </p>
        <p id="resultado"> <?= $resultado2 !== null ? $resultado2 : "" ?> </p>
    </form>

</body>
</html>