<?php

include('conexao.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Usuários</title>
    <style>
        body        { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        h1          { color: #333; }
        table       { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th          { background: #4a90e2; color: white; padding: 12px 16px; text-align: left; }
        td          { padding: 12px 16px; border-bottom: 1px solid #eee; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f0f6ff; }
        .btn        { display: inline-block; padding: 6px 14px; border-radius: 4px; text-decoration: none; font-size: 13px; }
        .btn-edit   { background: #f0a500; color: white; margin-right: 6px; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-add    { background: #27ae60; color: white; padding: 10px 20px; font-size: 15px; margin-bottom: 20px; }
        .msg-sucesso{ background: #d4edda; color: #155724; padding: 10px 16px; border-radius: 6px; margin-bottom: 16px; }
    </style>
</head>
<body>

<h1>Lista de Usuários</h1>

<?php

if (isset($_GET["msg"])) {

    if ($_GET["msg"] == "cadastrado") {
        echo '<p class="msg-sucesso">✅ Usuário cadastrado com sucesso!</p>';
    }
    if ($_GET["msg"] == "editado") {
        echo '<p class="msg-sucesso">✅ Usuário editado com sucesso!</p>';
    }
    if ($_GET["msg"] == "deletado") {
        echo '<p class="msg-sucesso">✅ Usuário deletado com sucesso!</p>';
    }
}
?>

<a href="cadastrar.php" class="btn btn-add">+ Cadastrar Novo Usuário</a>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Idade</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>

    <?php

    $resultado = $conn->query("SELECT * FROM usuarios ORDER BY id ASC");

    if ($resultado->num_rows == 0) {

        echo '<tr><td colspan="5">Nenhum usuário cadastrado ainda.</td></tr>';
    } else {

        while ($linha = $resultado->fetch_assoc()) {
            echo "<tr>";
            echo "  <td>" . $linha["id"]    . "</td>";
            echo "  <td>" . $linha["nome"]  . "</td>";
            echo "  <td>" . $linha["email"] . "</td>";
            echo "  <td>" . $linha["idade"] . "</td>";
            echo "  <td>";
            echo "    <a href='editar.php?id=" . $linha["id"] . "' class='btn btn-edit'>✏️ Editar</a>";
            echo "    <a href='deletar.php?id=" . $linha["id"] . "' class='btn btn-delete' onclick='return confirm(\"Tem certeza que quer deletar?\")'>🗑️ Deletar</a>";
            echo "  </td>";
            echo "</tr>";
        }
    }
    ?>

    </tbody>
</table>

</body>
</html>
