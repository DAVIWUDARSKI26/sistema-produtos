<?php include 'config/db.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Lista de Produtos</h2>
    <a href="add.php">+ Adicionar Produto</a><br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Imagem</th>
            <th>Ações</th>
        </tr>

        <?php
        $sql = "SELECT * FROM produtos";
        $stmt = $pdo->query($sql);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['nome']}</td>";
            echo "<td>R$ {$row['preco']}</td>";
            echo "<td><img src='uploads/{$row['imagem']}' width='60'></td>";
            echo "<td>
                    <a href='edit.php?id={$row['id']}'>Editar</a> | 
                    <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Excluir este produto?\")'>Excluir</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
