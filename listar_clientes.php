<?php
include 'conexao.php';

$stmt = $pdo->query("SELECT * FROM clientes ORDER BY data_cadastro DESC");
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Imobiliária</title>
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
        <h2>Clientes Cadastrados</h2>
        
        <?php if (count($clientes) > 0): ?>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Endereço</th>
                            <th>Cidade</th>
                            <th>Bairro</th>
                            <th>Data de Cadastro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($cliente['nome']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['cpf']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['endereco']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['cidade']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['bairro']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($cliente['data_cadastro'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>Nenhum cliente cadastrado ainda.</p>
        <?php endif; ?>
    </main>

   
</body>
</html>