<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produto</title>
</head>
<body>
    <form action="processarCadastrarP.php" method="post">
        <label for="nome">Nome do Produto:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="codigo">Código de barras</label>
        <input type="text" id="codigo" name="codigo" required><br><br>

        <label for="descricao">Descrição:</label>
        <input type="text" id="descricao" name="descricao" required><br><br>

        <label for="precoVenda">Preço de Venda:</label>
        <input type="number" id="precoVenda" name="precoVenda" step="0.01" required><br><br>

        <label for="precoCompra">Preço de Compra:</label>
        <input type="number" id="precoCompra" name="precoCompra" step="0.01" required><br><br>

        <label for="precoCusto">Preço de Custo:</label>
        <input type="number" id="precoCusto" name="precoCusto" step="0.01" required><br><br>

        <label for="quantidade">Quantidade em Estoque:</label>
        <input type="number" id="quantidade" name="quantidade" required><br><br>

        <label for="Embalagem">Embalagem:</label> <br><br>
        
        <label for="caixa">caixa</label>
        <input type="radio" id="radio_caixa" name="embalagem" required><br><br>
        
        <label for="pacote">pacote</label>
        <input type="radio" id="radio_pacote" name="embalagem" required><br><br>
        
        <label for="unidade">unidade</label>
        <input type="radio" id="radio_unidade" name="embalagem" required><br><br>
        
        <label for="duzia">duzia</label>
        <input type="radio" id="radio_duzia" name="embalagem" required><br><br>
        
        <label for="rolo">rolo</label>
        <input type="radio" id="radio_rolo" name="embalagem" required><br><br>

        <input type="submit" value="Cadastrar Produto">
    </form>
</body>
</html>