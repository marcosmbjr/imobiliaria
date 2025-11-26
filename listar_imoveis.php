<?php
include 'conexao.php';

$stmt = $pdo->query("SELECT * FROM imoveis ORDER BY data_cadastro DESC");
$imoveis = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imóveis - Imobiliária</title>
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
        <h2>Imóveis Cadastrados</h2>
        
        <?php if (count($imoveis) > 0): ?>
            <div class="cards-container">
                <?php foreach ($imoveis as $imovel): ?>
                    <div class="property-card">
                        <div class="property-header">
                            <h3><?php echo htmlspecialchars($imovel['tipo_imovel']); ?></h3>
                            <span class="property-purpose <?php echo strtolower($imovel['finalidade']); ?>">
                                <?php echo $imovel['finalidade']; ?>
                            </span>
                        </div>
                        
                        <div class="property-location">
                            <p><?php echo htmlspecialchars($imovel['localizacao']); ?></p>
                        </div>
                        
                        <div class="property-details">
                            <?php if ($imovel['area_construida']): ?>
                                <div class="detail">
                                    <span>Área Construída:</span>
                                    <span><?php echo $imovel['area_construida']; ?> m²</span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($imovel['area_terreno']): ?>
                                <div class="detail">
                                    <span>Área do Terreno:</span>
                                    <span><?php echo $imovel['area_terreno']; ?> m²</span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($imovel['quartos']): ?>
                                <div class="detail">
                                    <span>Quartos:</span>
                                    <span><?php echo $imovel['quartos']; ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($imovel['banheiros']): ?>
                                <div class="detail">
                                    <span>Banheiros:</span>
                                    <span><?php echo $imovel['banheiros']; ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($imovel['vagas_garagem']): ?>
                                <div class="detail">
                                    <span>Vagas:</span>
                                    <span><?php echo $imovel['vagas_garagem']; ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($imovel['descricao']): ?>
                            <div class="property-description">
                                <p><?php echo htmlspecialchars($imovel['descricao']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="property-footer">
                            <small>Cadastrado em: <?php echo date('d/m/Y', strtotime($imovel['data_cadastro'])); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhum imóvel cadastrado ainda.</p>
        <?php endif; ?>
    </main>
</body>
</html>