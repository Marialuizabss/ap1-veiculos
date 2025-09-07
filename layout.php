<?php
// layout.php - usado como base
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title><?= $titulo ?? "Ótima Veículos" ?></title>
  <style>
    body { margin:0; font-family: Arial, sans-serif; display:flex; height:100vh }
    .menu { width:220px; background:#003f5c; color:white; padding:20px; }
    .menu h2 { font-size:18px; margin-bottom:20px; }
    .menu a { display:block; color:white; text-decoration:none; margin:10px 0; padding:8px; border-radius:5px; }
    .menu a:hover { background:#2f4f6f; }
    .conteudo { flex:1; padding:20px; overflow:auto; background:#f5f5f5; }
    h1 { margin-top:0 }
    .card { background:white; padding:15px; border-radius:8px; margin-bottom:20px; box-shadow:0 2px 4px rgba(0,0,0,0.1) }
  </style>
</head>
<body>
  <div class="menu">
    <h2>🚗 Ótima Veículos</h2>
    <a href="index.php">🏠 Início</a>
    <a href="estoque.php">📦 Estoque</a>
    <a href="vendidos.php">📉 Vendidos</a>
    <a href="cadastrarVeiculo.php">➕ Cadastrar Veículo</a>
    <a href="cadastrarMarca.php">🏷️ Cadastrar Marca</a>
  </div>
  <div class="conteudo">
