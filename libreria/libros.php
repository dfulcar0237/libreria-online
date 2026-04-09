<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Libros</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
    <h2>📖 Lista de Libros</h2>

    <?php
    $sql = "SELECT * FROM titulos";
    $result = $conn->query($sql);

    foreach ($result as $row) {
        echo "<div class='card'>";
        
        echo "<strong>Titulo:</strong> " . ($row['titulo'] ?? $row['nombre'] ?? 'N/A') . "<br>";
        echo "<strong>Precio:</strong> " . ($row['precio'] ?? $row['costo'] ?? 'N/A') . "<br>";

        echo "</div>";
    }
    ?>

    <a href="index.php">⬅ Volver</a>
</div>

</body>
</html>