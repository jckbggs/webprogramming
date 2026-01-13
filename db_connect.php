

<?php

//the format of this document was from an ai (chatgbt) but the contents are written by hand and based on research

$host = '127.0.0.1';
$port = 3306;
$db   = 'database';
$user = 'student';
$pass = 'student';
$charset = 'utf8mb4'; //recommended character set

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$pdo = new PDO($dsn, $user, $pass, $options);


$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, //exeptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, //fetch returns associative arrays
    PDO::ATTR_EMULATE_PREPARES => FALSE, //forces prepared statements
];

try{ //prevents script crash on connection fail
    $pdo = new PDO($data_source_name, $user, $pass, $options);
}
catch (PDOException $e) {
    exit('Connection failed: ' . $e->getMessage());
}


?>