<?php
$servername = "localhost";
$username = "root";  
$password = ""; 
$dbname = "usf"; 

$database = new mysqli($servername, $username, $password, $dbname);

if ($database->connect_error) {
    die("error de inicio de sesion: " . $database->connect_error);
}

// Función para registrar actividad en el log
function log_activity($database, $email, $usertype, $action, $details = null) {
    $stmt = $database->prepare("INSERT INTO activity_log (email, usertype, action, details) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssss", $email, $usertype, $action, $details);
        $stmt->execute();
        $stmt->close();
    }
}
?>

