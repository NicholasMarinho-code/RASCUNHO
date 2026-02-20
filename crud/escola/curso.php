<?php
include 'conexao.php';

if(isset($_POST['salvar'])){
    $nome = $_POST['nome'];
    $carga = $_POST['carga'];
    $conn->query("INSERT INTO curso (nome, carga_horaria) VALUES ('$nome', '$carga')");
}

if(isset($_GET['excluir'])){
    $id = $_GET['excluir'];
    $conn->query("DELETE FROM curso WHERE id=$id");
}

$result = $conn->query("SELECT * FROM curso");
?>

<h2>Cadastro de Curso</h2>
<form method="POST">
    Nome: <input type="text" name="nome" required>
    Carga Horária: <input type="number" name="carga" required>
    <button name="salvar">Salvar</button>
</form>

<h3>Lista de Cursos</h3>
<?php while($row = $result->fetch_assoc()): ?>
    <?= $row['nome'] ?> - <?= $row['carga_horaria'] ?>h
    <a href="?excluir=<?= $row['id'] ?>">Excluir</a>
    <br>
<?php endwhile; ?>  