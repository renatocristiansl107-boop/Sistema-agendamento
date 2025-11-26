<?php
session_start();
if($_SESSION['tipo'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

include '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome     = $_POST['nome'];
    $email    = $_POST['email'];
    $telefone = $_POST['telefone'];
    $curso    = $_POST['curso'];
    $senha    = md5($_POST['senha']);

    // inserir aluno
    $conn->query("INSERT INTO alunos (nome, email, telefone, curso, senha) 
                  VALUES ('$nome','$email','$telefone','$curso','$senha')");

    $aluno_id = $conn->insert_id;

    // inserir usuário aluno
    $conn->query("INSERT INTO usuarios (usuario, senha, tipo, aluno_id) 
                  VALUES ('$email', '$senha', 'aluno', '$aluno_id')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastrar Aluno</title>
<link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<h1>Cadastrar Novo Aluno</h1>

<form method="post">
    <label>Nome:</label>
    <input type="text" name="nome" required>

    <label>Email (será o login do aluno):</label>
    <input type="email" name="email" required>

    <label>Telefone:</label>
    <input type="text" name="telefone">

    <label>Curso:</label>
    <input type="text" name="curso" required>

    <label>Senha do Aluno:</label>
    <input type="password" name="senha" required>

    <button type="submit">Cadastrar</button>
</form>

<a href="index.php">Voltar</a>

</body>
</html>
