<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo_imovel = $_POST['tipo_imovel'];
    $finalidade = $_POST['finalidade'];
    $localizacao = $_POST['localizacao'];
    $area_construida = $_POST['area_construida'] ?: null;
    $area_terreno = $_POST['area_terreno'] ?: null;
    $quartos = $_POST['quartos'] ?: null;
    $banheiros = $_POST['banheiros'] ?: null;
    $vagas_garagem = $_POST['vagas_garagem'] ?: null;
    $descricao = $_POST['descricao'];

    try {
        $stmt = $pdo->prepare("INSERT INTO imoveis (tipo_imovel, finalidade, localizacao, area_construida, area_terreno, quartos, banheiros, vagas_garagem, descricao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$tipo_imovel, $finalidade, $localizacao, $area_construida, $area_terreno, $quartos, $banheiros, $vagas_garagem, $descricao]);
        $mensagem = "Imóvel cadastrado com sucesso!";
    } catch(PDOException $e) {
        $erro = "Erro ao cadastrar imóvel: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Imóvel - Imobiliária</title>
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
        <h2>Cadastrar Imóvel</h2>
        
        <?php if (isset($mensagem)): ?>
            <div class="alert success"><?php echo $mensagem; ?></div>
        <?php endif; ?>
        
        <?php if (isset($erro)): ?>
            <div class="alert error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST" class="form-cadastro">
            <div class="form-group">
                <label for="tipo_imovel">Tipo de Imóvel:</label>
                <select id="tipo_imovel" name="tipo_imovel" required>
                    <option value="">Selecione...</option>
                    <option value="Casa">Casa</option>
                    <option value="Apartamento">Apartamento</option>
                    <option value="Terreno">Terreno</option>
                    <option value="Kitnet">Kitnet</option>
                    <option value="Sobrado">Sobrado</option>
                    <option value="Chácara">Chácara</option>
                    <option value="Sítio">Sítio</option>
                </select>
            </div>

            <div class="form-group">
                <label for="finalidade">Finalidade:</label>
                <select id="finalidade" name="finalidade" required>
                    <option value="">Selecione...</option>
                    <option value="Venda">Venda</option>
                    <option value="Aluguel">Aluguel</option>
                </select>
            </div>

            <div class="form-group">
                <label for="localizacao">Localização:</label>
                <input type="text" id="localizacao" name="localizacao" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="area_construida">Área Construída (m²):</label>
                    <input type="number" id="area_construida" name="area_construida" step="0.01">
                </div>

                <div class="form-group">
                    <label for="area_terreno">Área do Terreno (m²):</label>
                    <input type="number" id="area_terreno" name="area_terreno" step="0.01">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="quartos">Quantidade de Quartos:</label>
                    <input type="number" id="quartos" name="quartos" min="0">
                </div>

                <div class="form-group">
                    <label for="banheiros">Quantidade de Banheiros:</label>
                    <input type="number" id="banheiros" name="banheiros" min="0">
                </div>

                <div class="form-group">
                    <label for="vagas_garagem">Vagas de Garagem:</label>
                    <input type="number" id="vagas_garagem" name="vagas_garagem" min="0">
                </div>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao" rows="4"></textarea>
            </div>

            <button type="submit" class="btn">Cadastrar Imóvel</button>
        </form>
    </main>
</body>
</html>