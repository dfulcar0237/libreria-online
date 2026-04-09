<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Autores</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
    <h2>✍️ Lista de Autores</h2>

    <?php
    $sql = "SELECT * FROM autores";
    $result = $conn->query($sql);

    foreach ($result as $row) {
        echo "<div class='card'>";
        
        echo "<strong>Nombre:</strong> " . ($row['nombre'] ?? 'N/A') . "<br>";

        echo "</div>";
    }
    ?>

    <a href="index.php">⬅ Volver</a>
</div>

</body>
</html>