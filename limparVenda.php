<?php
include "config.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ ID de veículo inválido.");
}

$id = (int) $_GET['id'];

$sql = "UPDATE veiculo
        SET dataVenda = NULL,
            valorVenda = NULL
        WHERE idVeiculo = $id";

if (mysqli_query($conn, $sql)) {
    echo "✅ Venda removida com sucesso! <a href='visualizar.php?id=$id'>Voltar</a>";
} else {
    echo "❌ Erro: " . mysqli_error($conn);
}
?>
