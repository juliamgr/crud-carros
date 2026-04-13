<link rel="stylesheet" href="style.css">
<?php include 'conexao.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM carro WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
    Placa: <input name="placa" value="<?= $row['placa'] ?>"><br>
    Cor: <input name="nomecor" value="<?= $row['nomecor'] ?>"><br>
    Modelo: <input name="nomemodelo" value="<?= $row['nomemodelo'] ?>"><br>
    Marca: <input name="nomemarca" value="<?= $row['nomemarca'] ?>"><br>
    Ano: <input name="ano" value="<?= $row['ano'] ?>"><br>
    Valor: <input name="valor" value="<?= $row['valor'] ?>"><br>
    <button type="submit">Atualizar</button>
</form>

<?php
if ($_POST) {
    $sql = "UPDATE Carro SET
        placa='{$_POST['placa']}',
        nomecor='{$_POST['nomecor']}',
        nomemodelo='{$_POST['nomemodelo']}',
        nomemarca='{$_POST['nomemarca']}',
        ano='{$_POST['ano']}',
        valor='{$_POST['valor']}'
        WHERE id=$id";

    $conn->query($sql);
    header("Location: index.php");
}
?>