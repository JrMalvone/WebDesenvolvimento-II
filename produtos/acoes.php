<?php
require 'conexao.php'; // Chama a conexão com o banco

// Cadastrar ou Vender (Via Formulário)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = isset($_POST['descricao']) ? $_POST['descricao'] : '';
    $categoria = isset($_POST['categoria']) ? $_POST['categoria'] : '';
    
    $valor_compra_raw = isset($_POST['valor_compra']) ? $_POST['valor_compra'] : '0';
    $compra = str_replace(',', '.', $valor_compra_raw);
    
    $valor_venda_raw = isset($_POST['valor_venda']) ? $_POST['valor_venda'] : '0';
    $venda = str_replace(',', '.', $valor_venda_raw);
    
    $estoque = isset($_POST['qtd_estoque']) ? $_POST['qtd_estoque'] : 0;

    if (isset($_POST['btn_cadastrar'])) {
        $stmt = $pdo->prepare("INSERT INTO produtos (descricao, categoria, valor_compra, valor_venda, qtd_estoque) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(array($descricao, $categoria, $compra, $venda, $estoque));
        header("Location: index.php");
        exit;
    } 
    elseif (isset($_POST['btn_vender'])) {
        $stmt = $pdo->prepare("UPDATE produtos SET qtd_estoque = qtd_estoque - 1 WHERE descricao = ? AND qtd_estoque > 0");
        $stmt->execute(array($descricao));
        header("Location: index.php");
        exit;
    }
}

// Ação de Excluir (Via Tabela)
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->execute(array($id));
    header("Location: index.php");
    exit;
}
?>