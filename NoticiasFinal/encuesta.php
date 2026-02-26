<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Encuesta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px;
        }
        h2 {
            color: #0055a5;
            text-align: center;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
            width: 350px;
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="submit"] {
            background-color: #0055a5;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background-color: #003f7f;
        }
        table {
            border-collapse: collapse;
            width: 300px;
            text-align: center;
            margin-bottom: 20px;
            background-color: #fff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }
        th {
            background-color: #0055a5;
            color: white;
        }
        a {
            text-decoration: none;
            color: #0055a5;
            font-weight: bold;
        }
        a:hover {
            color: #003f7f;
        }
    </style>
</head>
<body>
<h2>Encuesta</h2>
<form method="post" action="encuesta.php">
    <p>¿Te gusta nuestra inmobiliaria?</p>
    <input type="radio" name="respuesta" value="si" id="si" required>
    <label for="si">Sí</label><br>
    <input type="radio" name="respuesta" value="no" id="no">
    <label for="no">No</label><br>
    <input type="submit" value="Votar">
</form>
<?php
$conexion = include 'Conexion.php';
if (isset($_POST['respuesta'])) {
    $opcion = $_POST['respuesta'];
    if ($opcion == 'si') {
        $consulta = "UPDATE votos SET votos1 = votos1 + 1 WHERE id = 1";
    } else {
        $consulta = "UPDATE votos SET votos2 = votos2 + 1 WHERE id = 1";
    }
    $conexion->query($consulta);
    $resultado = $conexion->query("SELECT * FROM votos WHERE id = 1");
    $fila = $resultado->fetch_assoc();
    echo "Su voto ha sido registrado. ¡Gracias por participar!";
   
}

$conexion->close();
?>

<p><a href="index.html">Volver al inicio</a></p>
 <a href="verResultado.php">Ver Resultado</a>
</body>
</html>
