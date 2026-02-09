<?php
require_once 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajes Recibidos</title>
</head>
<body>
    <h1>Mensajes de Contacto</h1>
    
    <?php
    try {
        // Consulta para obtener todos los mensajes
        $sql = "SELECT * FROM contacts ORDER BY created_at DESC";
        $stmt = $pdo->query($sql);
        $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Verificar si hay mensajes
        if (count($mensajes) > 0) {
            echo "<p>Total de mensajes: " . count($mensajes) . "</p>";
            ?>
            
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mensajes as $mensaje): ?>
                    <tr>
                        <td><?php echo $mensaje['id_contact']; ?></td>
                        <td><?php echo $mensaje['first_name']; ?></td>
                        <td><?php echo $mensaje['last_name']; ?></td>
                        <td><?php echo $mensaje['email_address']; ?></td>
                        <td><?php echo $mensaje['query_type']; ?></td>
                        <td><?php echo $mensaje['message']; ?></td>
                        <td><?php echo $mensaje['created_at']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php
        } else {
            echo "<p>No hay mensajes todavía.</p>";
        }
        
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    ?>
    
</body>
</html>

