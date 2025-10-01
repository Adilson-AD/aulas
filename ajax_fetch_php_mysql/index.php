<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Exemplo AJAX com MySQL</title>
  <style>
    table { border-collapse: collapse; width: 50%; margin-top: 20px; }
    th, td { border: 1px solid #999; padding: 8px; text-align: left; }
    form { margin-top: 20px; }
    input { margin: 5px; padding: 5px; }
  </style>
</head>
<body>

<h2>Cadastro de Usuários</h2>

<form id="formUsuario">
  <input type="text" id="nome" name="nome" placeholder="Nome" required>
  <input type="email" id="email" name="email" placeholder="E-mail" required>
  <button type="submit">Cadastrar</button>
</form>

<p id="mensagem"></p>

<h2>Lista de Usuários</h2>
<button id="carregar">Carregar Usuários</button>

<table id="tabela">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Email</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>

<script>
function carregarUsuarios() {
  fetch("buscar.php")
    .then(response => response.json())
    .then(dados => {
      let tbody = document.querySelector("#tabela tbody");
      tbody.innerHTML = "";

      dados.forEach(usuario => {
        let tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${usuario.id}</td>
          <td>${usuario.nome}</td>
          <td>${usuario.email}</td>
        `;
        tbody.appendChild(tr);
      });
    })
    .catch(error => console.error("Erro ao carregar:", error));
}

document.getElementById("carregar").addEventListener("click", carregarUsuarios);

// Formulário de cadastro
document.getElementById("formUsuario").addEventListener("submit", function(e) {
  e.preventDefault();

  let nome = document.getElementById("nome").value;
  let email = document.getElementById("email").value;

  fetch("inserir.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "nome=" + encodeURIComponent(nome) + "&email=" + encodeURIComponent(email)
  })
  .then(response => response.json())
  .then(resposta => {
    document.getElementById("mensagem").innerText = resposta.mensagem;

    if (resposta.status === "sucesso") {
      document.getElementById("formUsuario").reset();
      carregarUsuarios(); // atualiza a lista automaticamente
    }
  })
  .catch(error => console.error("Erro ao cadastrar:", error));
});
</script>

</body>
</html>
