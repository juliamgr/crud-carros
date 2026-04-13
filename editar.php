<link rel="stylesheet" href="style.css">
<?php include 'conexao.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM carro WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST" enctype="multipart/form-data">
    Placa: <input name="placa" value="<?= $row['placa'] ?>"><br>
    Cor: <input name="nomecor" value="<?= $row['nomecor'] ?>"><br>
    Modelo: <input name="nomemodelo" value="<?= $row['nomemodelo'] ?>"><br>
    Marca: <input name="nomemarca" value="<?= $row['nomemarca'] ?>"><br>
    Ano: <input name="ano" value="<?= $row['ano'] ?>"><br>
    Valor: <input name="valor" value="<?= $row['valor'] ?>"><br>

    Imagem atual:<br>
    <img src="img/<?= $row['imagem'] ?>" width="150"><br><br>

    Nova imagem:
    <input type="file" name="imagem"><br>

    <button type="submit">Atualizar</button>
</form>

<?php
if ($_POST) {

    $imagem = $row['imagem'];

    if (!empty($_FILES['imagem']['name'])) {
        $imagem = $_FILES['imagem']['name'];
        move_uploaded_file($_FILES['imagem']['tmp_name'], "img/" . $imagem);
    }

    $sql = "UPDATE Carro SET
        placa='{$_POST['placa']}',
        nomecor='{$_POST['nomecor']}',
        nomemodelo='{$_POST['nomemodelo']}',
        nomemarca='{$_POST['nomemarca']}',
        ano='{$_POST['ano']}',
        valor='{$_POST['valor']}',
        imagem='$imagem'
        WHERE id=$id";

    $conn->query($sql);

    header("Location: index.php");
}
?>
<script>
document.querySelector('input[name="imagem"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.width = 150;
        document.body.appendChild(img);
    }
});
</script>