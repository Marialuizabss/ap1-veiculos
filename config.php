<?php
$host = "localhost";
$user = "root";   // usuário padrão do MySQL no XAMPP
$pass = "";       // senha padrão no XAMPP é vazia
$db   = "otimaveiculos"; // nome do banco criado

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("❌ Erro na conexão: " . mysqli_connect_error());
}
?>
