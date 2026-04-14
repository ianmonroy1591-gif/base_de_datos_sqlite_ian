<?php
// Conexión a SQLite (crea database.db automáticamente)
$db = new PDO('sqlite:database.db');

// Crear tabla si no existe
$db->exec("CREATE TABLE IF NOT EXISTS tareas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT,
    descripcion TEXT
)");

// Guardar datos con POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    $stmt = $db->prepare("INSERT INTO tareas (nombre, descripcion) VALUES (?, ?)");
    $stmt->execute([$nombre, $descripcion]);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Tareas</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }
        input, textarea {
            width: 300px;
            margin-bottom: 10px;
        }
        table {
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
        }
    </style>
</head>
<body>

<h2>Agregar Tarea</h2>

<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre de la tarea" required><br>
    <textarea name="descripcion" placeholder="Descripción"></textarea><br>
    <button type="submit">Guardar</button>
</form>

<h2>Lista de Tareas</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
    </tr>

<?php
// Mostrar tareas
$result = $db->query("SELECT * FROM tareas");

foreach ($result as $row) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nombre']}</td>
            <td>{$row['descripcion']}</td>
          </tr>";
}
?>

</table>

</body>
</html>