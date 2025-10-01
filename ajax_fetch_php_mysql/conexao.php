<?php
$host = "localhost";   // ou 127.0.0.1
$usuario = "root";     // usuário do MySQL (padrão do XAMPP)
$senha = "";           // senha (no XAMPP geralmente vazio)
$banco = "teste";      // nome da sua base de dados

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
