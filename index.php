<?php
require_once __DIR__ . '/countries.php';

$result = null;
$msg = null;

if (!empty($_GET['country'])) {
    [$result, $msg] = fetchCountryInfo($_GET['country']);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Países</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>🌎 Consulta de Informações sobre Países</h1>

    <form method="GET" class="form-search">
        <input 
            type="text" 
            name="country" 
            placeholder="Digite o nome de um país..." 
            value="<?php echo htmlspecialchars($_GET['country'] ?? ''); ?>" 
            required
        >
        <button type="submit">Pesquisar</button>
    </form>

    <?php if ($msg): ?>
        <div class="alert"><?php echo htmlspecialchars($msg); ?></div>
    <?php elseif ($result): ?>
        <section class="card-country">
            <h2><?php echo htmlspecialchars($result['name']['common']); ?></h2>
            <ul class="info-list">
                <li><strong>Nome Oficial:</strong> <?php echo htmlspecialchars($result['name']['official']); ?></li>
                <li><strong>Capital:</strong> <?php echo htmlspecialchars(implode(', ', $result['capital'] ?? ['Não disponível'])); ?></li>
                <li><strong>Continente:</strong> <?php echo htmlspecialchars($result['region']); ?></li>
                <li><strong>População:</strong> <?php echo number_format($result['population'], 0, ',', '.'); ?></li>
                <li><strong>Idiomas:</strong> <?php echo htmlspecialchars(implode(', ', $result['languages'] ?? ['Não informado'])); ?></li>
                <li><strong>Moedas:</strong>
                    <?php
                    if (!empty($result['currencies'])) {
                        foreach ($result['currencies'] as $sigla => $info) {
                            echo htmlspecialchars("{$info['name']} ({$sigla})");
                        }
                    } else {
                        echo "Não disponível";
                    }
                    ?>
                </li>
            </ul>
            <img src="<?php echo htmlspecialchars($result['flags']['png']); ?>" alt="Bandeira de <?php echo htmlspecialchars($result['name']['common']); ?>">
        </section>
    <?php endif; ?>
</body>
</html>
