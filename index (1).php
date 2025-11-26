<?php
session_start();

if(!isset($_SESSION['usuario']) || $_SESSION['tipo'] != 'aluno'){
    header("Location: ../index.php");
    exit;
}

include '../conexao.php';

$aluno_id = $_SESSION['aluno_id'];

$aluno = $conn->query("SELECT * FROM alunos WHERE id=$aluno_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Área do Aluno</title>
<link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<h1>Bem-vindo, <?= $aluno['nome'] ?></h1>

<p><strong>Email:</strong> <?= $aluno['email'] ?></p>
<p><strong>Telefone:</strong> <?= $aluno['telefone'] ?></p>
<p><strong>Curso:</strong> <?= $aluno['curso'] ?></p>

<a href="logout.php">Sair</a>

</body>
</html>
