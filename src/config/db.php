<?php
// เน€เธเธฅเธตเนเธขเธ [เธฃเธซเธฑเธชเธเธฑเธเธจเธถเธเธฉเธฒ] เน€เธเนเธเธฃเธซเธฑเธชเธเธญเธเธเธธเธ“เนเธซเนเธ•เธฃเธเธเธฑเธเนเธ docker-compose
$host = "db";
$db_name = "final_db_67712551";
$username = "root";
$password = "root";

$conn = null;
$db_connect_error = null;

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    // echo "Connected successfully";
} catch(PDOException $e) {
    $db_connect_error = $e->getMessage();
    // echo "Connection failed: " . $e->getMessage();
}

function db(): PDO
{
    global $conn, $db_connect_error;
    if ($conn instanceof PDO) {
        return $conn;
    }
    throw new RuntimeException('Connection failed: ' . ($db_connect_error ?? 'unknown error'));
}
?>