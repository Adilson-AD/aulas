<?php
header("Content-Type: application/json"); // resposta será JSON

include "conexao.php";

$sql = "SELECT id, nome, email FROM tabela";  // tabela de exemplo
$result = $conn->query($sql);

$dados = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $dados[] = $row; // adiciona cada linha ao array
    }
}

// Retorna em formato JSON para o fetch
echo json_encode($dados);

$conn->close();
?>
