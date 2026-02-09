<?php

require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capturar los datos
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $query_type = $_POST['query_type'];
    $message = $_POST['message'];
    $consent = isset($_POST['consent']) ? 'yes' : 'no';
    
    // Array para almacenar errores
    $errors = [];
    
    // Validar que no estén vacíos
    if (empty($first_name)) {
        $errors[] = "El nombre es obligatorio";
    }
    
    if (empty($last_name)) {
        $errors[] = "El apellido es obligatorio";
    }
    
    // Validar formato de email
    if (empty($email)) {
        $errors[] = "El email es obligatorio";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El email no tiene un formato válido";
    }
    
    // Validar query_type
    if (!in_array($query_type, ['general', 'support'])) {
        $errors[] = "Tipo de consulta inválido";
    }
    
    if (empty($message)) {
        $errors[] = "El mensaje es obligatorio";
    }
    
    if ($consent !== 'yes') {
        $errors[] = "Debes aceptar el consentimiento";
    }
    
    // Verificar si hay errores
    if (!empty($errors)) {
        echo "<h2>Errores encontrados:</h2>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>" . $error . "</li>";
        }
        echo "</ul>";
    } else {
        // Si no hay errores, guardar en la base de datos
        try {
            $sql = "INSERT INTO contacts (first_name, last_name, email_address, query_type, message, consent) 
                    VALUES (:first_name, :last_name, :email, :query_type, :message, :consent)";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':email' => $email,
                ':query_type' => $query_type,
                ':message' => $message,
                ':consent' => $consent
            ]);
            
            echo "<h2>✅ Mensaje enviado exitosamente</h2>";
            echo "<p>Gracias por contactarnos.</p>";
            
        } catch(PDOException $e) {
            echo "<h2>❌ Error al guardar</h2>";
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }
    
} else {
    echo "Acceso no permitido";
}
?>

