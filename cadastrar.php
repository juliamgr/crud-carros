<?php include 'conexao.php'; ?>
<link rel="stylesheet" href="style.css">

<form method="POST">
    Placa: <input name="placa"><br>
    Cor: <input name="nomecor"><br>
    Modelo: <input name="nomemodelo"><br>
    Marca: <input name="nomemarca"><br>
    Ano: <input name="ano"><br>
    Valor: <input name="valor"><br>
    <button type="submit">Salvar</button>
</form>

<?php
if ($_POST) {
    $sql = "INSERT INTO carro 
    (placa, nomecor, nomemodelo, nomemarca, ano, valor)
    VALUES 
    ('{$_POST['placa']}', '{$_POST['nomecor']}', '{$_POST['nomemodelo']}', '{$_POST['nomemarca']}', '{$_POST['ano']}', '{$_POST['valor']}')";

    $conn->query($sql);
    header("Location: index.php");
}
?>