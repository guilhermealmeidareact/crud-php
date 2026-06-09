<?php

$host   = "sql202.infinityfree.com";  
$usuario = "if0_42075449";      
$senha   = "Gui7174A";          
$banco   = "if0_42075449_crud_php";  

$conn = new mysqli(
    getenv('MYSQLHOST'),
    getenv('MYSQLUSER'),
    getenv('MYSQLPASSWORD'),
    getenv('MYSQLDATABASE'),
    getenv('MYSQLPORT')
);

if ($conn->connect_error) {
    die("❌ Erro na conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>