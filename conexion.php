<?php
// Datos de conexión
$host = 'localhost';
$dbname = 'contact_formdb';
$username = 'root';
$password = ''; // Vacía en XAMPP por defecto

try {
    // Crear conexión PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Configurar PDO para que muestre errores
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Mensaje de éxito (opcional, solo para probar)
    // echo "Conexión exitosa";
    
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>

