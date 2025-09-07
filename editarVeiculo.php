<?php
include "config.php";

$mensagem = "";
$sucesso = false;

// pega id da URL
$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID do veículo não informado.");
}

// busca veículo
$sql = "SELECT * FROM Veiculo WHERE idVeiculo = $id";
$result = mysqli_query($conn, $sql);
$veiculo = mysqli_fetch_assoc($result);

if (!$veiculo) {
    die("Veículo não encontrado.");
}

// atualizar veículo
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $modelo = $_POST['modelo'];
    $anoFab = $_POST['anoFab'];
    $anoMod = $_POST['anoMod'];
    $placa = $_POST['placa'];
    $dataCompra = $_POST['dataCompra'];
    $cor = $_POST['cor'];
    $valorCompra = $_POST['valorCompra'];
    $idMarca = $_POST['idMarca'];

    $sqlUpdate = "UPDATE Veiculo 
                  SET modeloVeiculo='$modelo',
                      anoFab='$anoFab',
                      anoMod='$anoMod',
                      placaVeiculo='$placa',
                      dataCompra='$dataCompra',
                      corVeiculo='$cor',
                      valorCompra='$valorCompra',
                      idMarca='$idMarca'
                  WHERE idVeiculo=$id";

    if (mysqli_query($conn, $sqlUpdate)) {
        $mensagem = "Veículo atualizado com sucesso!";
        $sucesso = true;
        // recarrega dados atualizados
        $result = mysqli_query($conn, "SELECT * FROM Veiculo WHERE idVeiculo = $id");
        $veiculo = mysqli_fetch_assoc($result);
    } else {
        $mensagem = "Erro ao atualizar: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Veículo</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin:0;
      background:#004D61;
      display:flex;
      justify-content:center;
      align-items:center;
      height:100vh;
      color:white;
    }
    .form-card {
      background:#004D61;
      padding:30px;
      border-radius:10px;
      width:350px;
      text-align:center;
    }
    .form-card img {
      max-width:150px;
      margin-bottom:20px;
    }
    .form-card input, .form-card select {
      width:100%;
      padding:10px;
      margin:10px 0;
      border:none;
      border-radius:5px;
      font-size:14px;
    }
    .form-card button {
      background:#ff4d4d;
      color:white;
      border:none;
      padding:12px;
      width:100%;
      border-radius:5px;
      font-weight:bold;
      cursor:pointer;
      font-size:15px;
    }
    .form-card button:hover {
      background:#e03e3e;
    }
    .alerta {
      margin-bottom:15px;
      padding:10px;
      border-radius:5px;
      font-weight:bold;
    }
    .sucesso { background:#28a745; }
    .erro { background:#dc3545; }
  </style>
</head>
<body>
  <div class="form-card">
    <img src="logo.png" alt="Ótima Veículos">

    <?php if ($mensagem): ?>
      <div class="alerta <?= $sucesso ? 'sucesso' : 'erro' ?>">
        <?= $mensagem ?>
      </div>
    <?php endif; ?>

    <h2>✏️ Editar Veículo</h2>

    <form method="POST">
      <input type="text" name="modelo" value="<?= htmlspecialchars($veiculo['modeloVeiculo']) ?>" required>
      <input type="number" name="anoFab" value="<?= $veiculo['anoFab'] ?>" required>
      <input type="number" name="anoMod" value="<?= $veiculo['anoMod'] ?>" required>
      <input type="text" name="placa" value="<?= htmlspecialchars($veiculo['placaVeiculo']) ?>" required>
      <input type="date" name="dataCompra" value="<?= $veiculo['dataCompra'] ?>" required>
      <input type="text" name="cor" value="<?= htmlspecialchars($veiculo['corVeiculo']) ?>" required>
      <input type="number" step="0.01" name="valorCompra" value="<?= $veiculo['valorCompra'] ?>" required>

      <select name="idMarca" required>
        <?php
        $resMarcas = mysqli_query($conn, "SELECT * FROM marca");
        while ($m = mysqli_fetch_assoc($resMarcas)) {
            $sel = $m['idMarca'] == $veiculo['idMarca'] ? "selected" : "";
            echo "<option value='{$m['idMarca']}' $sel>{$m['nomeMarca']}</option>";
        }
        ?>
      </select>

      <button type="submit">Atualizar Veículo</button>
    </form>
  </div>
</body>
</html>
