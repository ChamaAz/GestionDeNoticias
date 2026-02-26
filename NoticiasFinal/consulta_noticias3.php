<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Noticias</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .contenedor {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            margin-right: 5px;
        }

        select {
            padding: 5px 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            padding: 6px 20px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #007bff;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table img {
            display: block;
            max-width: 100px;
            height: auto;
        }

        a {
            display: inline-block;
            text-decoration: none;
            color: #007bff;
            margin-top: 10px;
        }

        a:hover {
            text-decoration: underline;
        }

        p {
            text-align: center;
            color: #555;
        }

    </style>
</head>
<body>

<div class="contenedor">

<h2>Consulta de Noticias</h2>

<form method="post" action="consulta_noticias3.php">
    <label for="categoria">Mostrar noticias de la categoría:</label>
    <select name="categoria" id="categoria">
        <option value="todas">Todas</option>
        <option value="promociones">Promociones</option>
        <option value="ofertas">Ofertas</option>
        <option value="costas">Costas</option>
    </select>
    <input type="submit" value="Actualizar">
</form>

<?php
$conexion = include('Conexion.php');

if (isset($_POST['categoria'])) {
    $categoria = $_POST['categoria'];
    if ($categoria == "todas") {
        $consulta = "SELECT * FROM noticias";
    } else {
        $consulta = "SELECT * FROM noticias WHERE categoria='$categoria'";
    }

    $resultado = $conexion->query($consulta);

    if ($resultado->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>Título</th>
                    <th>Texto</th>
                    <th>Categoría</th>
                    <th>Fecha</th>
                    <th>Imagen</th>
                </tr>";

        while($fila = $resultado->fetch_assoc()) {
            echo "<tr>
                    <td>{$fila['TITULO']}</td>
                    <td>{$fila['texto']}</td>
                    <td>{$fila['categoria']}</td>
                    <td>{$fila['fecha']}</td>
                    <td><img src='{$fila['imagen']}' alt='Imagen'></td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No hay noticias en esta categoría.</p>";
    }
}

$conexion->close();
?>

<a href="index.html">Volver al menú</a>

</div>

</body>
</html>
