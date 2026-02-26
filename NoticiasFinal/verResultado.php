<?php
$conexion = include 'Conexion.php';
$miConsulta = "SELECT votos1, votos2 FROM votos WHERE id = 1";
$resultado = mysqli_query($conexion, $miConsulta);
if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
//obtiene los votos
$fila = mysqli_fetch_assoc($resultado);
//aqui calculamos la suma de los votos
$total = $fila['votos1'] + $fila['votos2'];
if ($total == 0) {
    $porcentaje_si = $porcentaje_no = 0;
} else {
    $porcentaje_si = round(($fila['votos1'] / $total) * 100, 1);
    $porcentaje_no = round(($fila['votos2'] / $total) * 100, 1);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultados de la Encuesta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f0f2f5;
        }
        h2 {
            color: #333;
        }
        .barra {
            height: 20px;
            text-align: right;
            padding-right: 5px;
            color: #fff;
            border-radius: 4px;
            margin-bottom: 5px;
        }
        .barra-si { background-color: orange; }
        .barra-no { background-color: blue; }
        table {
            border-collapse: collapse;
            width: 300px;
            margin-top: 15px;
            background-color: #fff;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Resultados de la encuesta</h2>
<p>Total de votos: <?php echo $total; ?></p>
<p>Sí: <?php echo $fila['votos1']; ?> (<?php echo $porcentaje_si; ?>%)</p>
<div class="barra barra-si" style="width: <?php echo $porcentaje_si; ?>%;"></div>
<p>No: <?php echo $fila['votos2']; ?> (<?php echo $porcentaje_no; ?>%)</p>
<div class="barra barra-no" style="width: <?php echo $porcentaje_no; ?>%;"></div>
<table>
    <tr><th>Opción</th><th>Votos</th></tr>
    <tr><td>Sí</td><td><?php echo $fila['votos1']; ?></td></tr>
    <tr><td>No</td><td><?php echo $fila['votos2']; ?></td></tr>
</table>
<a href="encuesta.php">Volver a la pagina de votacion</a>
</body>
</html>
