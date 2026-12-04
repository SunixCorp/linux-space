<?php

$host = "sql205.infinityfree.com";
$dbname = "if0_43597448_linuxspace";
$username = "if0_43597448";
$password = "hNpB74a3vO2KkG7";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

   session_start();
$session = session_id();

    $ahora = time();

    $stmt = $pdo->prepare("
        INSERT INTO visitantes_online (session_id, ultima_actividad)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE ultima_actividad = VALUES(ultima_actividad)
    ");

    $stmt->execute([$session, $ahora]);

    $pdo->exec("DELETE FROM visitantes_online WHERE ultima_actividad < " . ($ahora - 60));

    $total = $pdo->query("
        SELECT COUNT(*) FROM visitantes_online
    ")->fetchColumn();

    echo $total;

} catch (PDOException $e) {
    http_response_code(500);
    echo "Error de conexión";
}

?>