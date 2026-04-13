<?php
include 'conexao.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM carro WHERE id = $id";

    if ($conn->query($sql)) {
        echo "<script>
                alert('Carro excluído com sucesso!');
                window.location.href='index.php';
              </script>";
    } else {
        echo "Erro ao excluir: " . $conn->error;
    }
} else {
    echo "ID não foi enviado!";
}
?>