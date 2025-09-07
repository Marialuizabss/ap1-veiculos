<?php
include "config.php";

// título da página
$titulo = "Veículos Vendidos";

// busca por modelo ou marca
$busca = $_GET['busca'] ?? '';

$sql = "SELECT v.*, m.nomeMarca 
        FROM veiculo v
        INNER JOIN marca m ON v.idMarca = m.idMarca
        WHERE v.dataVenda IS NOT NULL";

if ($busca !== '') {
    $busca = mysqli_real_escape_string($conn, $busca);
    $sql .= " AND (v.modeloVeiculo LIKE '%$busca%' OR m.nomeMarca LIKE '%$busca%')";
}

$result = mysqli_query($conn, $sql);

// abre layout
include "layout.php";
?>

<h1>📉 Veículos Vendidos</h1>

<!-- Barra de pesquisa -->
<form method="get" style="margin-bottom:20px;">
  <input type="text" name="busca" placeholder="Pesquisar por modelo ou marca"
         value="<?= htmlspecialchars($busca) ?>" style="padding:6px; width:250px;">
  <button type="submit">🔍 Buscar</button>
  <a href="vendidos.php">Limpar</a>
</form>

<!-- Grid de cards -->
<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:20px;">
  <?php if ($result && mysqli_num_rows($result) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div style="background:white; border-radius:8px; padding:15px; 
                  box-shadow:0 2px 6px rgba(0,0,0,0.1); text-align:center;">
        <img src="uploads/<?= htmlspecialchars($row['fotoVeiculo']) ?>" 
             alt="Foto do veículo" style="max-width:100%; height:150px; object-fit:cover; border-radius:5px;">
        <h3><?= htmlspecialchars($row['modeloVeiculo']) ?> - <?= htmlspecialchars($row['nomeMarca']) ?></h3>
        <p>Ano: <?= $row['anoFab'] ?>/<?= $row['anoMod'] ?></p>
        <p>Placa: <?= htmlspecialchars($row['placaVeiculo']) ?></p>
        <p>Cor: <?= htmlspecialchars($row['corVeiculo']) ?></p>
        <p><strong>Vendido por R$ <?= number_format($row['valorVenda'], 2, ',', '.') ?></strong></p>
        <p>Data da venda: <?= date("d/m/Y", strtotime($row['dataVenda'])) ?></p>
        <a href="visualizar.php?id=<?= $row['idVeiculo'] ?>" 
           style="display:inline-block; margin-top:8px; padding:8px 12px; 
                  background:#ff4d4d; color:white; text-decoration:none; 
                  border-radius:5px; font-size:14px;">🔍 Visualizar</a>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>Nenhum veículo vendido.</p>
  <?php endif; ?>
</div>

<?php include "footer.php"; ?>
