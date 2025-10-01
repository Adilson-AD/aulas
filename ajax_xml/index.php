<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Exemplo AJAX com XMLHttpRequest</title>
</head>
<body>

<h2>Enviar nome com XMLHttpRequest</h2>

<input type="text" id="nome" placeholder="Digite seu nome">
<button id="enviar">Enviar</button>

<div id="resultado"></div>

<script>
document.getElementById("enviar").addEventListener("click", function() {
    let nome = document.getElementById("nome").value;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "processa.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("resultado").innerHTML = xhr.responseText;
        }
    };

    xhr.send("nome=" + encodeURIComponent(nome));
});
</script>

</body>
</html>
