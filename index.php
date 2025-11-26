<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imobiliária</title>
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
        <section class="hero">
            <h2>Encontre o imóvel dos seus sonhos</h2>
            <p>Oferecemos as melhores opções de imóveis para venda e aluguel</p>
            <div class="cta-buttons">
                <a href="cadastro_cliente.php" class="btn">Cadastrar Cliente</a>
                <a href="cadastro_imovel.php" class="btn">Cadastrar Imóvel</a>
            </div>
        </section>

        <section class="status">
            <div class="status-card">
                <h3>Clientes Cadastrados</h3>
                <p>
                    <?php
                    include 'conexao.php';
                    $stmt = $pdo->query("SELECT COUNT(*) FROM clientes");
                    echo $stmt->fetchColumn();
                    ?>
                </p>
            </div>
            <div class="status-card">
                <h3>Imóveis Disponíveis</h3>
                <p>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) FROM imoveis");
                    echo $stmt->fetchColumn();
                    ?>
                </p>
            </div>
        </section>
    </main>
</body>
</html>