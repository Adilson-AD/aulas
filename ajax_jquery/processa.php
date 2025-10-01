<?php
if (isset($_POST['nome'])) {
    $nome = $_POST['nome'];
    echo "Olá, " . htmlspecialchars($nome) . "! Seja bem-vindo ao AJAX 🚀";
} else {
    echo "Nenhum nome recebido.";
}
?>
