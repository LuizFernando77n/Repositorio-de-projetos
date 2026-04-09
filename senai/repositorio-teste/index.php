<?php
include 'db.php';

// Processar envio
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome_projeto'];
    $descricao = $_POST['descricao'];
    $aluno = $_POST['aluno'];
    $instrutor = $_POST['instrutor'];

    $arquivo = $_FILES['arquivo'];
    $nomeArquivo = time() . "_" . $arquivo['name'];
    $caminho = "arquivos/" . $nomeArquivo;

    if (move_uploaded_file($arquivo['tmp_name'], $caminho)) {
        $sql = "INSERT INTO projetos (nome_projeto, descricao, aluno, instrutor, arquivo) 
                VALUES ('$nome','$descricao','$aluno','$instrutor','$nomeArquivo')";
        $conn->query($sql);
        $mensagem = "Projeto enviado com sucesso!";
    } else {
        $mensagem = "Erro ao enviar arquivo.";
    }
}

// Buscar todos os projetos
$result = $conn->query("SELECT * FROM projetos ORDER BY data_envio DESC");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Portal de Projetos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Portal de Projetos</h1>

    <!-- Formulário -->
    <h2>Enviar novo projeto</h2>
    <?php if (isset($mensagem)) echo "<p style='color:green;'>$mensagem</p>"; ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="nome_projeto" placeholder="Nome do Projeto" required>
        <textarea name="descricao" placeholder="Descrição do projeto" required></textarea>
        <input type="text" name="aluno" placeholder="Nome do aluno" required>
        <input type="text" name="instrutor" placeholder="Nome do instrutor" required>
        <input type="file" name="arquivo" required>
        <button type="submit">Enviar</button>
    </form>

    <hr>

    <!-- Lista de projetos -->
    <h2>Projetos enviados</h2>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="project-card">
            <h3><?= $row['nome_projeto'] ?></h3>
            <p><?= $row['descricao'] ?></p>
            <p><strong>Aluno:</strong> <?= $row['aluno'] ?></p>
            <p><strong>Instrutor:</strong> <?= $row['instrutor'] ?></p>
            <a href="arquivos/<?= $row['arquivo'] ?>" download>Baixar arquivo</a>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>