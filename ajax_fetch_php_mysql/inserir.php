<?php
header("Content-Type: application/json");
include "conexao.php";

// pega os dados enviados via fetch
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';

$resposta = [];

if (!empty($nome) && !empty($email)) {
    $stmt = $conn->prepare("INSERT INTO tabela (nome, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $nome, $email);

    if ($stmt->execute()) {
        $resposta["status"] = "sucesso";
        $resposta["mensagem"] = "Usuário inserido com sucesso!";
    } else {
        $resposta["status"] = "erro";
        $resposta["mensagem"] = "Erro ao inserir: " . $conn->error;
    }
    $stmt->close();
} else {
    $resposta["status"] = "erro";
    $resposta["mensagem"] = "Nome e e-mail são obrigatórios!";
}

echo json_encode($resposta);

$conn->close();
?>
