<?php
include 'conexao.php';

// CREATE
if(isset($_POST['salvar'])){
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $conn->query("INSERT INTO aluno (nome, email) VALUES ('$nome', '$email')");
}

// DELETE
if(isset($_GET['excluir'])){
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM aluno WHERE id=$id");
}

$result = $conn->query("SELECT * FROM aluno");
?>

<h2>Cadastro de Aluno</h2>
<form method="POST">
    Nome: <input type="text" name="nome" required>
    Email: <input type="email" name="email" required>
    <button name="salvar">Salvar</button>
</form>

<h3>Lista de Alunos</h3>
<?php while($row = $result->fetch_assoc()): ?>
    <?= $row['nome'] ?> - <?= $row['email'] ?>
    <a href="?excluir=<?= $row['id'] ?>">Excluir</a>
    <br>
<?php endwhile; ?>