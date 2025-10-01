<?php
if (isset($_POST['nome'])) {
    $nome = $_POST['nome'];
    echo "Olá, " . htmlspecialchars($nome) . "! Seja bem-vindo ao Fetch 🚀";
} else {
    echo "Nenhum nome recebido.";
}
?>
