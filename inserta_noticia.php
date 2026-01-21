
<?php
include 'Conexion.php';
$mensaje = "";
$error = "";
$noticia = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = trim($_POST['titulo']);
    $texto = trim($_POST['texto']);
    $categoria = trim($_POST['categoria']);
    $fecha = trim($_POST['fecha']);

    // Imagen nombre del archivo
    $imagen = $_FILES['imagen']['name'] ?? null;

    if (!empty($titulo) && !empty($texto) && !empty($categoria) && !empty($fecha)) {

        $sql = "INSERT INTO noticias (TITULO, TEXTO, CATEGORIA, FECHA, IMAGEN)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $titulo, $texto, $categoria, $fecha, $imagen);

        if ($stmt->execute()) {
            $mensaje = "Noticia insertada correctamente.";

            // Obtener la noticia insertada
            $id = $stmt->insert_id;
            $stmt2 = $conn->prepare("SELECT * FROM noticias WHERE ID = ?");
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
            $resultado = $stmt2->get_result();
            $noticia = $resultado->fetch_assoc();// Obtener la noticia como un array asociativo
            $stmt2->close();

        } else {
            $error = "Error al insertar la noticia.";
        }

        $stmt->close();
    } else {
        $error = "Todos los campos obligatorios deben rellenarse.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar noticia</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">

<h2>Insertar noticia</h2>

<?php if ($mensaje) echo "<p class='mensaje'>$mensaje</p>"; ?>
<?php if ($error) echo "<p class='error'>$error</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Título:</label>
    <input type="text" name="titulo">

    <label>Texto:</label>
    <textarea name="texto"></textarea>

    <label>Categoría:</label>
    <select name="categoria">
        <option value="promociones">Promociones</option>
        <option value="ofertas">Ofertas</option>
        <option value="costas">Costas</option>
    </select>

    <label>Fecha:</label>
    <input type="date" name="fecha">

    <label>Imagen:</label>
    <input type="file" name="imagen">

    <input type="submit" value="Insertar noticia">
</form>

<?php if ($noticia): ?>
<h3>Noticia insertada</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Categoría</th>
        <th>Fecha</th>
        <th>Imagen</th>
    </tr>
    <tr>
        <td><?= $noticia['ID'] ?></td>
        <td><?= $noticia['TITULO'] ?></td>
        <td><?= $noticia['CATEGORIA'] ?></td>
        <td><?= $noticia['FECHA'] ?></td>
        <td><?= $noticia['IMAGEN'] ?></td>
    </tr>
</table>
<?php endif; ?>

<p><a href="index.html">Volver al inicio</a></p>

</div>
</body>
</html>
