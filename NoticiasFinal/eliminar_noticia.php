<?php
$conex = include('Conexion.php');

$errores = [];
$mensajeOK = "";
$id = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = trim($_POST['id'] ?? "");

    if ($id === "") {
        $errores[] = "El Id es obligatorio";
    } elseif (!ctype_digit($id)) {
        $errores[] = "El Id debe ser un número entero";
    }

    if (empty($errores)) {
        $id = (int)$id;

        $stmt = $conex->prepare("DELETE FROM noticias WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $mensajeOK = "Noticia eliminada con éxito.";
            $id = "";
        } else {
            $errores[] = "No existe ninguna noticia con ese ID.";
        }

        $stmt->close();
    }
}
$conex->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Eliminar Noticia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }

        .contenedor {
            width: 350px;
            margin: 80px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #d9534f;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #c9302c;
        }

        .errores {
            color: red;
            margin-bottom: 10px;
        }

        .ok {
            color: green;
            margin-bottom: 10px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="contenedor">

    <h2>Eliminar Noticia</h2>

    <?php if (!empty($errores)) { ?>
        <ul class="errores">
            <?php foreach ($errores as $e) { ?>
                <li><?= $e ?></li>
            <?php } ?>
        </ul>
    <?php } ?>

    <?php if ($mensajeOK) { ?>
        <p class="ok"><?= $mensajeOK ?></p>
    <?php } ?>

    <form method="POST">
        <label for="id">ID de la Noticia</label>
        <input type="text" name="id" id="id" value="<?= htmlspecialchars($id) ?>">
        <br><br>
        <input type="submit" value="Eliminar">
    </form>

    <a href="index.html">Volver al menú</a>

</div>

</body>
</html>
