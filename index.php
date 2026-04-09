<?php
// Incluimos la conexión que acabas de hacer
include 'conexion.php';

// Consulta para traer los libros (usamos la tabla 'titulos')
$sql = "SELECT titulo, notas, precio FROM titulos";
$resultado = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Librería Online</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #333; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h1>📚 Listado de Libros Disponibles</h1>

    <table>
        <thead>
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Recorremos los resultados de la base de datos
            if (mysqli_num_rows($resultado) > 0) {
                while($fila = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>";
                    echo "<td>" . $fila['titulo'] . "</td>";
                    echo "<td>" . $fila['notas'] . "</td>";
                    echo "<td>$" . $fila['precio'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No hay libros registrados.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>