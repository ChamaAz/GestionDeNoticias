<?php
$conex = include('Conexion.php');
$consulta  = "SELECT * FROM noticias";
$resultado = $conex->query($consulta);
if (!$resultado) {
    die("Error al ejecutar la consulta.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Listado de Noticias</title>
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        img {
            max-width: 100px;
            height: auto;
        }
    </style>
</head>
<body>
    <h2>Listado de noticias</h2>
    <table>
        <tr>
            <th>Título</th>
            <th>Texto</th>
            <th>Categoría</th>
            <th>Fecha</th>
            <th>Imagen</th>
        </tr>

        <?php while ($row = $resultado->fetch_assoc()) : ?>
        <tr>
            <td><?= htmlspecialchars($row['TITULO']) ?></td>
            <td><?= htmlspecialchars($row['texto']) ?></td>
            <td><?= htmlspecialchars($row['categoria']) ?></td>
            <td><?= htmlspecialchars($row['fecha']) ?></td>
            <td>
                <?php if (!empty($row['imagen'])) : ?>
                    <img src="<?= htmlspecialchars($row['imagen']) ?>" width="90" alt="Imagen">
                <?php else : ?>
                    Sin imagen
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
<?php
$conex->close();
?>
<a href="index.html">Volver al Inicio</a>