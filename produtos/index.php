<?php
require 'conexao.php';

// Lógica de Pesquisa
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$query = "SELECT * FROM produtos";

if ($busca !== '') {
    $query .= " WHERE descricao LIKE :busca OR categoria LIKE :busca";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':busca', "%$busca%");
} else {
    $stmt = $pdo->prepare($query);
}

$stmt->execute();
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Controle de Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📦 Cadastro de Produto</h2>
    <form method="POST" action="acoes.php">
        <div class="form-grid">
            <div class="form-group">
                <label>Descrição</label>
                <input type="text" name="descricao" placeholder="Ex: Notebook Samsung" required>
            </div>
            <div class="form-group">
                <label>Categoria</label>
                <select name="categoria" required>
                    <option value="Informática">Informática</option>
                    <option value="Eletrônicos">Eletrônicos</option>
                    <option value="Móveis">Móveis</option>
                </select>
            </div>
            <div class="form-group">
                <label>Valor Compra (R$)</label>
                <input type="text" name="valor_compra" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label>Valor Venda (R$)</label>
                <input type="text" name="valor_venda" placeholder="0.00" required>
            </div>
        </div>
        <div class="form-grid" style="grid-template-columns: 1fr 3fr;">
            <div class="form-group">
                <label>Qtd. Estoque</label>
                <input type="number" name="qtd_estoque" required>
            </div>
        </div>

        <div class="botoes">
            <button type="submit" name="btn_cadastrar" class="btn-cadastrar">CADASTRAR PRODUTO</button>
            <button type="submit" name="btn_vender" class="btn-vender" formnovalidate>VENDER PRODUTO</button>
        </div>
    </form>

    <div class="header-inventario">
        <h2>📋 Inventário</h2>
        <form method="GET" action="index.php" class="search-box">
            <input type="text" name="busca" placeholder="Pesquisar por descrição ou categoria..." value="<?= htmlspecialchars($busca) ?>">
            <button type="submit" title="Pesquisar">🔍</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th style="text-align: left;">Descrição</th>
                <th style="text-align: left;">Categoria</th>
                <th>Venda</th>
                <th>Lucro Unit.</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $p): 
                $lucro = $p['valor_venda'] - $p['valor_compra'];
            ?>
                <tr>
                    <td style="text-align: left; font-weight: 600; color: #2d3748;"><?= htmlspecialchars($p['descricao']) ?></td>
                    <td style="text-align: left;"><?= htmlspecialchars($p['categoria']) ?></td>
                    <td>R$ <?= number_format($p['valor_venda'], 2, ',', '.') ?></td>
                    <td style="color: #38a169; font-weight: 600;">R$ <?= number_format($lucro, 2, ',', '.') ?></td>
                    <td><span class="badge-estoque"><?= $p['qtd_estoque'] ?></span></td>
                    <td>
                        <a href="acoes.php?excluir=<?= $p['id'] ?>" class="btn-excluir" title="Excluir produto" onclick="return confirm('Tem certeza que deseja excluir?');">❌</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($produtos) === 0): ?>
                <tr>
                    <td colspan="6" style="padding: 30px; color: #a0aec0;">Nenhum produto cadastrado ou encontrado na pesquisa.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>