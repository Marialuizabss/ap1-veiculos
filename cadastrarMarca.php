<?php
include "config.php";

$mensagem = "";
$sucesso = false;

// salvar marca
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nomeMarca = $_POST['nomeMarca'];
    $descMarca = $_POST['descMarca'];

    $sql = "INSERT INTO marca (nomeMarca, descMarca) VALUES ('$nomeMarca', '$descMarca')";
    if (mysqli_query($conn, $sql)) {
        $mensagem = "Marca adicionada com sucesso!";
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
  <title>Cadastrar Marca</title>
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
    input, textarea { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:5px; }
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
  <div class="container">
    <!-- conteúdo -->
    <div class="content">
      
      <?php if ($mensagem): ?>
        <div class="alerta <?= $sucesso ? 'sucesso' : 'erro' ?>">
          <?= $mensagem ?>
        </div>
      <?php endif; ?>

      <div class="form-card">
        <h2>🏷️ Cadastrar Nova Marca</h2>

        <form method="POST">
          <label>Nome da Marca</label>
          <input type="text" name="nomeMarca" required>

          <label>Descrição</label>
          <textarea name="descMarca" rows="3" required></textarea>

          <button type="submit">Adicionar Marca</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
