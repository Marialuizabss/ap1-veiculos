<?php
include "config.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ ID de veículo inválido.");
}

$id = (int) $_GET['id'];

// Buscar o veículo
$sql = "SELECT v.*, m.nomeMarca, m.descMarca 
        FROM veiculo v
        INNER JOIN marca m ON v.idMarca = m.idMarca
        WHERE v.idVeiculo = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("❌ Veículo não encontrado.");
}

$veiculo = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Visualizar Veículo</title>
  <style>
    .card { max-width:600px; margin:auto; padding:20px; border:1px solid #ccc; border-radius:8px; font-family:Arial,sans-serif }
    img { max-width:100%; height:auto; margin-bottom:10px }
    .actions a { margin-right:10px; text-decoration:none; padding:6px 12px; background:#eee; border-radius:5px }
    .actions a:hover { background:#ddd }
  </style>
</head>
<body>
  <div class="card">
    <h1><?= htmlspecialchars($veiculo['modeloVeiculo']) ?> - <?= htmlspecialchars($veiculo['nomeMarca']) ?></h1>
    <img src="uploads/<?= htmlspecialchars($veiculo['fotoVeiculo']) ?>" alt="Foto do veículo">
    <p><strong>Ano:</strong> <?= $veiculo['anoFab'] ?>/<?= $veiculo['anoMod'] ?></p>
    <p><strong>Placa:</strong> <?= htmlspecialchars($veiculo['placaVeiculo']) ?></p>
    <p><strong>Cor:</strong> <?= htmlspecialchars($veiculo['corVeiculo']) ?></p>
    <p><strong>Data da Compra:</strong> <?= $veiculo['dataCompra'] ?></p>
    <p><strong>Valor da Compra:</strong> R$ <?= number_format($veiculo['valorCompra'], 2, ',', '.') ?></p>

    <?php if ($veiculo['dataVenda']): ?>
      <p><strong>Data da Venda:</strong> <?= $veiculo['dataVenda'] ?></p>
      <p><strong>Valor da Venda:</strong> R$ <?= number_format($veiculo['valorVenda'], 2, ',', '.') ?></p>
    <?php else: ?>
      <p><em>Este veículo ainda está em estoque.</em></p>
    <?php endif; ?>

    <p><strong>Marca:</strong> <?= htmlspecialchars($veiculo['nomeMarca']) ?> (<?= htmlspecialchars($veiculo['descMarca']) ?>)</p>

    <div class="actions">
      <a href="editarVeiculo.php?id=<?= $veiculo['idVeiculo'] ?>">✏️ Editar</a>
      <a href="registrarVenda.php?id=<?= $veiculo['idVeiculo'] ?>">💰 Registrar Venda</a>
      <a href="limparVenda.php?id=<?= $veiculo['idVeiculo'] ?>">🧹 Limpar Venda</a>
      <a href="estoque.php">⬅ Voltar</a>
    </div>
  </div>
</body>
</html>
