<?php
session_start();
if($_SESSION['tipo'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

include '../conexao.php';

$id = $_GET['id'];

$aluno = $conn->query("SELECT * FROM alunos WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome     = $_POST['nome'];
    $email    = $_POST['email'];
    $telefone = $_POST['telefone'];
    $curso    = $_POST['curso'];

    $conn->query("UPDATE alunos SET 
                  nome='$nome',
                  email='$email',
                  telefone='$telefone',
                  curso='$curso'
                  WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Aluno</title>
<link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<h1>Editar Aluno</h1>

<form method="post">
    <label>Nome:</label>
    <input type="text" name="nome" value="<?= $aluno['nome'] ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $aluno['email'] ?>" required>

    <label>Telefone:</label>
    <input type="text" name="telefone" value="<?= $aluno['telefone'] ?>">

    <label>Curso:</label>
    <input type="text" name="curso" value="<?= $aluno['curso'] ?>" required>

    <button type="submit">Salvar</button>
</form>

<a href="index.php">Voltar</a>

</body>
</html>
