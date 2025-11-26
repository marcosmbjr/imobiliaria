<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];
    $cidade = $_POST['cidade'];
    $bairro = $_POST['bairro'];

    try {
        $stmt = $pdo->prepare("INSERT INTO clientes (nome, cpf, endereco, cidade, bairro) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $cpf, $endereco, $cidade, $bairro]);
        $mensagem = "Cliente cadastrado com sucesso!";
    } catch(PDOException $e) {
        $erro = "Erro ao cadastrar cliente: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Cliente - Imobiliária</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Imobiliária</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Início</a></li>
                    <li><a href="cadastro_cliente.php">Cadastrar Cliente</a></li>
                    <li><a href="cadastro_imovel.php">Cadastrar Imóvel</a></li>
                    <li><a href="listar_clientes.php">Clientes</a></li>
                    <li><a href="listar_imoveis.php">Imóveis</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Cadastrar Cliente</h2>
        
        <?php if (isset($mensagem)): ?>
            <div class="alert success"><?php echo $mensagem; ?></div>
        <?php endif; ?>
        
        <?php if (isset($erro)): ?>
            <div class="alert error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST" class="form-cadastro">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <div class="form-group">
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" required>
            </div>

            <div class="form-group">
                <label for="endereco">Endereço:</label>
                <input type="text" id="endereco" name="endereco" required>
            </div>

            <div class="form-group">
                <label for="cidade">Cidade:</label>
                <input type="text" id="cidade" name="cidade" required>
            </div>

            <div class="form-group">
                <label for="bairro">Bairro:</label>
                <input type="text" id="bairro" name="bairro" required>
            </div>

            <button type="submit" class="btn">Cadastrar Cliente</button>
        </form>
    </main>
</body>
</html>