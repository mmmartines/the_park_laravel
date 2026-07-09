<?php
$host = "GERONIMO\SQLEXPRESS";
$db = "ThePark";
$user = "sa";
$pass = "123456";

try {
    $dsn = "sqlsrv:Server=$host;Database=$db;TrustServerCertificate=true";
    $conn = new PDO($dsn, $user, $pass);
    echo "Connected successfully to $db\n";
    
    $stmt = $conn->query("select * from sys.sysobjects where id = object_id('migrations')");
    echo "Query executed\n";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
