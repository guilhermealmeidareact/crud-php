<?php

include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id    = $_POST["id"];       
    $nome  = $_POST["nome"];
    $email = $_POST["email"];
    $idade = $_POST["idade"];

    $id    = $conn->real_escape_string($id);
    $nome  = $conn->real_escape_string($nome);
    $email = $conn->real_escape_string($email);
    $idade = $conn->real_escape_string($idade);

    $sql = "UPDATE usuarios 
            SET nome='$nome', email='$email', idade=$idade 
            WHERE id=$id";

    $conn->query($sql);

    header("Location: index.php?msg=editado");
    exit();
}

if (!isset($_GET["id"])) {

    header("Location: index.php");
    exit();
}

$id = $_GET["id"];
$id = $conn->real_escape_string($id);

$resultado = $conn->query("SELECT * FROM usuarios WHERE id=$id LIMIT 1");

if ($resultado->num_rows == 0) {

    header("Location: index.php");
    exit();
}

$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <style>
        body     { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        h1       { color: #333; }
        label    { display: block; margin-top: 16px; font-weight: bold; color: #444; }
        input    { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; box-sizing: border-box; }
        .btn-salvar { margin-top: 24px; background: #f0a500; color: white; border: none; padding: 12px 28px; border-radius: 6px; font-size: 16px; cursor: pointer; width: 100%; }
        .btn-salvar:hover { background: #d4920a; }
        .btn-voltar { display: inline-block; margin-top: 14px; color: #4a90e2; text-decoration: none; }
        .card    { background: white; padding: 28px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        .info-id { color: #888; font-size: 13px; margin-bottom: 8px; }
    </style>
</head>
<body>

<h1>✏️ Editar Usuário</h1>

<div class="card">
    <p class="info-id">Editando usuário ID: #<?php echo $usuario["id"]; ?></p>

    <form action="editar.php" method="post">

        <input type="hidden" name="id" value="<?php echo $usuario["id"]; ?>">

        <label for="nome">Nome:</label>
        
        <?php echo $usuario["nome"]; ?> 
        
        <input type="text" id="nome" name="nome" 
               value="<?php echo $usuario["nome"]; ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" 
               value="<?php echo $usuario["email"]; ?>" required>

        <label for="idade">Idade:</label>
        <input type="number" id="idade" name="idade" 
               value="<?php echo $usuario["idade"]; ?>" min="1" max="120" required>

        <button type="submit" class="btn-salvar">💾 Salvar Alterações</button>

    </form>
</div>

<a href="index.php" class="btn-voltar">← Voltar para a lista</a>

</body>
</html>
