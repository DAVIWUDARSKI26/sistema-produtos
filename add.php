<?php include 'config/db.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Cadastrar Produto</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        Nome: <input type="text" name="nome" required><br><br>
        Descrição: <textarea name="descricao"></textarea><br><br>
        Preço: <input type="number" step="0.01" name="preco" required><br><br>
        Imagem: <input type="file" name="imagem"><br><br>
        <button type="submit" name="salvar">Salvar</button>
    </form>

    <a href="index.php">Voltar</a>

<?php
if (isset($_POST['salvar'])) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];

    $imagem = null;
    if (!empty($_FILES['imagem']['name'])) {
        $imagem = time() . '_' . $_FILES['imagem']['name'];
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $imagem);
    }

    $sql = "INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $descricao, $preco, $imagem]);

    echo "<p>Produto cadastrado com sucesso!</p>";
}
?>
</body>
</html>
