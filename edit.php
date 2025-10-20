<?php
include 'config/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    die("Produto não encontrado!");
}

if (isset($_POST['atualizar'])) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];

    $imagem = $produto['imagem'];
    if (!empty($_FILES['imagem']['name'])) {
        $imagem = time() . '_' . $_FILES['imagem']['name'];
        move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $imagem);
    }

    $sql = "UPDATE produtos SET nome=?, descricao=?, preco=?, imagem=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $descricao, $preco, $imagem, $id]);

    echo "<p>Produto atualizado!</p>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Editar Produto</title></head>
<body>
    <h2>Editar Produto</h2>
    <form method="POST" enctype="multipart/form-data">
        Nome: <input type="text" name="nome" value="<?= $produto['nome'] ?>" required><br><br>
        Descrição: <textarea name="descricao"><?= $produto['descricao'] ?></textarea><br><br>
        Preço: <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>" required><br><br>
        Imagem atual: <img src="uploads/<?= $produto['imagem'] ?>" width="80"><br><br>
        Nova imagem: <input type="file" name="imagem"><br><br>
        <button type="submit" name="atualizar">Atualizar</button>
    </form>
    <a href="index.php">Voltar</a>
</body>
</html>
