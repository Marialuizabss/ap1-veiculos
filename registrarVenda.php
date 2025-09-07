<?php
include "config.php";

$mensagem = "";
$sucesso = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['idVeiculo'];
    $data = $_POST['dataVenda'];
    $valor = $_POST['valorVenda'];

    $sql = "UPDATE Veiculo 
            SET dataVenda='$data', valorVenda='$valor' 
            WHERE idVeiculo=$id";

    if (mysqli_query($conn, $sql)) {
        $mensagem = "Venda registrada com sucesso!";
        $sucesso = true;
    } else {
        $mensagem = "Erro ao registrar venda: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Registrar Venda</title>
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
      width:300px;
      text-align:center;
    }
    .form-card img {
      max-width:150px;
      margin-bottom:20px;
    }
    .form-card input {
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

    <form method="POST">
      <input type="hidden" name="idVeiculo" value="<?= $_GET['id'] ?? '' ?>">

      <input type="date" name="dataVenda" required placeholder="Data da venda">
      <input type="number" name="valorVenda" required step="0.01" placeholder="Valor da venda">

      <button type="submit">Mover para vendidos</button>
    </form>
  </div>
</body>
</html>
