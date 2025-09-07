<?php
$titulo = "Ótima Veículos - Início";
include __DIR__ . "/layout.php";
?>

<div style="text-align:center;">
  <!-- Logo -->
  <div style="margin-bottom:30px;">
    <img src="logo.png" alt="Ótima Veículos" style="max-width:220px;">
    <h1 style="color:#003f5c; margin-top:10px;">Ótima Veículos</h1>
  </div>

  <!-- Cards principais -->
  <div style="display:flex; justify-content:center; gap:30px; flex-wrap:wrap;">
    
    <a href="estoque.php" style="text-decoration:none; color:inherit;">
      <div style="width:220px; background:#eee; border-radius:8px; overflow:hidden; 
                  box-shadow:0 2px 6px rgba(0,0,0,0.2);">
        <div style="padding:30px; font-size:70px;">🚗</div>
        <div style="background:#ff6b6b; color:white; padding:12px; font-weight:bold;">
          Estoque de Veículos
        </div>
      </div>
    </a>

    <a href="vendidos.php" style="text-decoration:none; color:inherit;">
      <div style="width:220px; background:#eee; border-radius:8px; overflow:hidden; 
                  box-shadow:0 2px 6px rgba(0,0,0,0.2);">
        <div style="padding:30px; font-size:70px;">💰</div>
        <div style="background:#ff6b6b; color:white; padding:12px; font-weight:bold;">
          Veículos Vendidos
        </div>
      </div>
    </a>

    <a href="cadastrarVeiculo.php" style="text-decoration:none; color:inherit;">
      <div style="width:220px; background:#eee; border-radius:8px; overflow:hidden; 
                  box-shadow:0 2px 6px rgba(0,0,0,0.2);">
        <div style="padding:30px; font-size:70px;">🔑</div>
        <div style="background:#ff6b6b; color:white; padding:12px; font-weight:bold;">
          Adicionar Veículo
        </div>
      </div>
    </a>

  </div>
</div>

<?php include "footer.php"; ?>