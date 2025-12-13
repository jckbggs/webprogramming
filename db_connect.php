

<?php

//the format of this document was from an ai (chatgbt) but the contents are written by hand and based on research

$Host = 'localhost';
$db = 'database';
$user = 'student'; 
$pass = 'student';
$charset = 'utf8mb4'; //recommended character set

$data_source_name = "mysql = host = $host; dbname = $db; charset = $charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXEPTION, //exeptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, //fetch returns associative arrays
    PDO::ATTR_EMULATE_PREPARES => FALSE, //forces prepared statements
];

try{ //prevents script crash on connection fail
    $pdo = new PDO($data_source_name, $user, $pass, $options);
}
catch(PDOexeption $e){
    exit('connection failed:'
    $e->getmessage())
}

?>