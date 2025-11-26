<?php
require='db.php';

if($_SERVER["REQUEST_METHOD"] =="POST"){
    $nome_do_produto = $_POST['nome'],
    $codigo_de_barras = $_POST['codigo'],
    $descricao = $_POST['descricao'],
    $preco_de_venda = $_POST['precoVenda'],
    $preco_de_compra = $_POST['precoCompra'],
    $preco_de_custo = $_POST['precoCusto'],
    $quantidade_em_estoque = $_POST['quantidade'];
    $embalagem = $_POST['embalagem'];
     $sql = "INSERT INTO cadastraProduto (nome_do_produto, codigo_de_barras, descricao, preco_venda, preco_compra, preco_custo, quantidade_em_estoque, embalagem) VALUES (:nome_do_produto, :codigo_de_barras, :descricao, :preco_de_venda, :preco_de_compra, :preco_de_custo, :quantidade_em_estoque, :embalagem)";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nome_do_produto', $nome_do_produto); 
    $stmt->bindParam(':codigo_de_barras', $codigo_de_barras);
    $stmt->bindParam(':descricao', $descricao);
    $stmt->bindParam(':preco_de_venda', $preco_de_venda);
    $stmt->bindParam(':preco_de_compra', $preco_de_compra);
    $stmt->bindParam(':preco_de_custo', $preco_de_custo);
    $stmt->bindParam(':quantidade_em_estoque', $quantidade_em_estoque);
    $stmt->bindParam(':embalagem', $embalagem); 

    if($stmt->execute()){
        echo "Produto cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar o produto.";
    }
}
?>
