<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Exemplo AJAX com Fetch</title>
</head>
<body>

<h2>Enviar nome com Fetch</h2>

<input type="text" id="nome" placeholder="Digite seu nome">
<button id="enviar">Enviar</button>

<div id="resultado"></div>

<script>
document.getElementById("enviar").addEventListener("click", function() {
    let nome = document.getElementById("nome").value;

    fetch("processa.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "nome=" + encodeURIComponent(nome)
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById("resultado").innerHTML = data;
    })
    .catch(error => {
        console.error("Erro:", error);
    });
});
</script>

</body>
</html>

