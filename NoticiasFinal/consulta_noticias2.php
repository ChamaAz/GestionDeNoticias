<?php
$conexion = include('Conexion.php');
$porPagina = 2;//define cuántas noticias mostrar por página

//obtener total de registros
function obtenerTotalRegistros($conexion) {
    $consulta = "SELECT COUNT(*) AS total FROM noticias";//para saber cuántas filas hay en la tabla
    $resultado = $conexion->query($consulta);//devuelve un array asociativo con la columna total
    return $resultado->fetch_assoc()['total'];
}
function obtenerNoticias($conexion, $pagina, $porPagina) {
    $empezaMostrar = ($pagina - 1) * $porPagina;
    $consulta = "SELECT * FROM noticias ORDER BY id DESC LIMIT $empezaMostrar, $porPagina";
    $resultado = $conexion->query($consulta);
    $noticias = [];
    while ($fila = $resultado->fetch_assoc()) {
        $noticias[] = $fila;
    }
    return $noticias;
}

//mostrar botones de paginación
function mostrarPaginacion($pagina, $totalPaginas) {
    echo '<div class="paginacion">';
    // Botón Anterior
    if ($pagina > 1) {
        echo '<a class="btn" href="?pagina=' . ($pagina - 1) . '">Anterior</a>';
    } else {
        echo '<span class="btn disabled">Anterior</span>';
    }
    // Números de página
    for ($i = 1; $i <= $totalPaginas; $i++) {
        if ($i == $pagina) {
            echo '<span class="btn active">' . $i . '</span>';
        } else {
            echo '<a class="btn" href="?pagina=' . $i . '">' . $i . '</a>';
        }
    }
    // Botón Siguiente
    if ($pagina < $totalPaginas) {
        echo '<a class="btn" href="?pagina=' . ($pagina + 1) . '">Siguiente</a>';
    } else {
        echo '<span class="btn disabled">Siguiente</span>';
    }
    echo '</div>';
}

$totalRegistros = obtenerTotalRegistros($conexion);
$totalPaginas = ceil($totalRegistros / $porPagina);
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) 
    $pagina = 1;
if ($pagina > $totalPaginas) 
    $pagina = $totalPaginas;

// Mostrar noticias
$noticias = obtenerNoticias($conexion, $pagina, $porPagina);
foreach ($noticias as $fila) {
    echo "<div class='noticia'>";
    echo "<h3>{$fila['titulo']}</h3>";
    echo "<p>{$fila['texto']}</p>";
    echo "<p>{$fila['categoria']}</p>";
    echo "<p>{$fila['fecha']}</p>";
    echo "</div>";
}

// Mostrar paginación
mostrarPaginacion($pagina, $totalPaginas);
?>
<p><a href="index.html">Volver al inicio</a></p>
<!-- CSS -->
<style>
.paginacion {
    margin-top: 20px;
}
.btn {
    padding: 6px 12px;
    margin: 2px;
    border: 1px solid #333;
    text-decoration: none;
    color: black;
    border-radius: 4px;
}
.btn:hover {
    background-color: #ddd;
}
.btn.active {
    background-color: #333;
    color: white;
    font-weight: bold;
}
.btn.disabled {
    color: #aaa;
    border-color: #aaa;
    cursor: not-allowed;
    background-color: #f2f2f2;
}
.noticia {
    border-bottom: 1px solid #ccc;
    margin-bottom: 10px;
    padding-bottom: 10px;
}
</style>