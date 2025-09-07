<?php
include "config.php";

$mensagem = "";
$sucesso = false;

// salvar veículo
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $modelo = $_POST['modelo'];
    $anoFab = $_POST['anoFab'];
    $anoMod = $_POST['anoMod'];
    $placa = $_POST['placa'];
    $dataCompra = $_POST['dataCompra'];
    $cor = $_POST['cor'];
    $idMarca = $_POST['idMarca'];
    $valorCompra = $_POST['valorCompra'];

    // upload da foto
    $fotoNome = null;
    if (!empty($_FILES['foto']['name'])) {
        $fotoNome = time() . "_" . basename($_FILES["foto"]["name"]);
        $destino = "uploads/" . $fotoNome;
        move_uploaded_file($_FILES["foto"]["tmp_name"], $destino);
    }

    $sql = "INSERT INTO Veiculo (modeloVeiculo, anoFab, anoMod, placaVeiculo, corVeiculo, dataCompra, valorCompra, fotoVeiculo, idMarca) 
            VALUES ('$modelo', '$anoFab', '$anoMod', '$placa', '$cor', '$dataCompra', '$valorCompra', '$fotoNome', '$idMarca')";

    if (mysqli_query($conn, $sql)) {
        $mensagem = "Veículo adicionado com sucesso!";
        $sucesso = true;
    } else {
        $mensagem = "Erro ao cadastrar: " . mysqli_error($conn);
    }
}
include "layout.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Adicionar Veículo</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:0; }
    .container { display:flex; }
    .sidebar { width:220px; background:#004D61; color:white; padding:20px; height:100vh; }
    .sidebar h2 { font-size:18px; }
    .sidebar a { color:white; text-decoration:none; display:block; margin:10px 0; }
    .content { flex:1; padding:40px; position:relative; }
    .form-card { background:white; padding:30px; border-radius:8px; max-width:600px; margin:auto; box-shadow:0 3px 6px rgba(0,0,0,0.2); }
    .form-card h2 { margin-bottom:20px; }
    label { font-weight:bold; display:block; margin-top:15px; }
    input, select { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:5px; }
    button { margin-top:20px; background:#ff4d4d; color:white; border:none; padding:12px; width:100%; border-radius:5px; font-size:16px; cursor:pointer; }
    button:hover { background:#e03e3e; }

    /* Mensagem de alerta */
    .alerta { 
      position:absolute; 
      top:20px; 
      right:20px; 
      padding:12px 20px; 
      border-radius:5px; 
      font-weight:bold;
      color:white; 
      box-shadow:0 2px 6px rgba(0,0,0,0.2); 
      animation: fadeIn 0.5s ease;
    }
    .sucesso { background:#28a745; } /* verde */
    .erro { background:#dc3545; }    /* vermelho */

    @keyframes fadeIn {
      from { opacity:0; transform:translateY(-10px); }
      to { opacity:1; transform:translateY(0); }
    }
  </style>
</head>
<body>
    <!-- conteúdo -->
    <div class="content">
      
      <?php if ($mensagem): ?>
        <div class="alerta <?= $sucesso ? 'sucesso' : 'erro' ?>">
          <?= $mensagem ?>
        </div>
      <?php endif; ?>

      <div class="form-card">
        <h2>✏️ Adicionar Novo Veículo</h2>

        <form method="POST" enctype="multipart/form-data">
          <label>Nome/Modelo do veículo</label>
          <input type="text" name="modelo" required>

          <label>Ano Fabricação</label>
          <input type="number" name="anoFab" required min="1900" max="2099">

          <label>Ano Modelo</label>
          <input type="number" name="anoMod" required min="1900" max="2099">

          <label>Placa</label>
          <input type="text" name="placa" required>

          <label>Data da compra</label>
          <input type="date" name="dataCompra" required>

          <label>Cor do veículo</label>
          <input type="text" name="cor" required>

          <label>Valor de compra</label>
          <input type="number" name="valorCompra" required step="0.01">

          <label>Marca</label>
          <select name="idMarca" required>
            <option value="">-- Selecione a marca --</option>
            <?php
            $resMarcas = mysqli_query($conn, "SELECT * FROM marca");
            while ($m = mysqli_fetch_assoc($resMarcas)) {
                echo "<option value='{$m['idMarca']}'>{$m['nomeMarca']}</option>";
            }
            ?>
          </select>

          <label>Foto do veículo</label>
          <input type="file" name="foto" accept="image/*">

          <button type="submit">Adicionar Novo Veículo</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
