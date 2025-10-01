<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Exemplo AJAX com PHP</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Enviar nome para o PHP</h2>

<input type="text" id="nome" placeholder="Digite seu nome">
<button id="enviar">Enviar</button>

<div id="resultado"></div>

<script> // Exemplo de ajax usando o method Post - JQuery
  $(document).ready(function(){
    $("#enviar").click(function(){
      var nome = $("#nome").val();

      $.ajax({
        url: "processa.php",       // arquivo PHP que vai processar
        method: "POST",            // método (pode ser GET também)
        data: { nome: nome },      // dados enviados
        success: function(resposta){
          $("#resultado").html(resposta); // mostra a resposta do PHP
        }
      });
    });
  });
</script>

</body>
</html>
