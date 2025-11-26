<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['tipo'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include '../conexao.php';

$result = $conn->query("SELECT * FROM alunos");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Admin - Lista de Alunos</title>
<link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<h1>Área Administrativa</h1>

<a href="cadastrar.php" class="botao">Cadastrar Novo Aluno</a>
<a href="logout.php" class="botao sair">Sair</a>

<table>
<tr>
<th>Nome</th>
<th>Email</th>
<th>Telefone</th>
<th>Curso</th>
<th>Ações</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['nome'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['telefone'] ?></td>
<td><?= $row['curso'] ?></td>
<td>
    <a href="editar.php?id=<?= $row['id'] ?>">Editar</a> |
    <a href="excluir.php?id=<?= $row['id'] ?>" onclick="return confirm('Excluir aluno?')">Excluir</a>
</td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
