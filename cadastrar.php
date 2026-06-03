<?php

include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome  = $_POST["nome"];
    $email = $_POST["email"];
    $idade = $_POST["idade"];

    $nome  = $conn->real_escape_string($nome);
    $email = $conn->real_escape_string($email);
    $idade = $conn->real_escape_string($idade);

    $sql = "INSERT INTO usuarios (nome, email, idade) 
            VALUES ('$nome', '$email', $idade)";

    $conn->query($sql);

    header("Location: index.php?msg=cadastrado");
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
    <style>
        body     { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        h1       { color: #333; }
        label    { display: block; margin-top: 16px; font-weight: bold; color: #444; }
        input    { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; box-sizing: border-box; }
        .btn-salvar  { margin-top: 24px; background: #27ae60; color: white; border: none; padding: 12px 28px; border-radius: 6px; font-size: 16px; cursor: pointer; width: 100%; }
        .btn-salvar:hover { background: #219150; }
        .btn-voltar { display: inline-block; margin-top: 14px; color: #4a90e2; text-decoration: none; }
        .card    { background: white; padding: 28px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
    </style>
</head>
<body>

<h1>➕ Cadastrar Usuário</h1>

<div class="card">

    <form action="cadastrar.php" method="post">

        <label for="nome">Nome:</label>
        
        <input type="text" id="nome" name="nome" placeholder="Ex: João Silva" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Ex: joao@email.com" required>

        <label for="idade">Idade:</label>
        <input type="number" id="idade" name="idade" placeholder="Ex: 25" min="1" max="120" required>

        <button type="submit" class="btn-salvar">💾 Salvar Usuário</button>

    </form>
</div>

<a href="index.php" class="btn-voltar">← Voltar para a lista</a>

</body>
</html>
