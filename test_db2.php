<?php
$hosts = ["127.0.0.1", "localhost", "GERONIMO\SQLEXPRESS"];
$dbs = ["the_park", "ThePark", "master"];
$user = "sa";
$pass = "123456";

foreach ($hosts as $host) {
    foreach ($dbs as $db) {
        try {
            $dsn = "sqlsrv:Server=$host;Database=$db;TrustServerCertificate=true";
            $conn = new PDO($dsn, $user, $pass);
            echo "SUCCESS: Host: $host, DB: $db\n";
        } catch (PDOException $e) {
            echo "FAILED: Host: $host, DB: $db -> " . $e->getMessage() . "\n";
        }
    }
}
