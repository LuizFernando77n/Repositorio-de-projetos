<?php
$servername = "localhost";
$username = "root"; // padrão XAMPP
$password = "";     // padrão XAMPP
$dbname = "portal_projetos";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Checar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>