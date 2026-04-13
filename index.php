<?php 
error_reporting(E_ALL);
ini_set("display_errors", 1);

include 'conexao.php'; 
?>

<link rel="stylesheet" href="style.css">

<header>carros kkk</header>

<div class="banner">
    Encontre o carro dos seus sonhos..
</div>

<div class="container">

<div class="top-bar">
    <h2>Carros disponíveis</h2>
    <a href="cadastrar.php" class="btn">+ Cadastrar Carro</a>
</div>

<div class="grid">

<?php
$result = $conn->query("SELECT * FROM Carro");

while($row = $result->fetch_assoc()) {
?>

<div class="card">
<img src="<?= $row['imagem'] ?>">

    <div class="card-content">
        <h3><?= $row['nomemodelo'] ?></h3>
        <p><strong>Marca:</strong> <?= $row['nomemarca'] ?></p>
        <p><strong>Cor:</strong> <?= $row['nomecor'] ?></p>
        <p><strong>Ano:</strong> <?= $row['ano'] ?></p>
        <p><strong>Valor:</strong> R$ <?= $row['valor'] ?></p>

        <div class="actions">
            <a href="editar.php?id=<?= $row['id'] ?>" class="edit">Editar</a>
            <a href="excluir.php?id=<?= $row['id'] ?>" class="delete">Excluir</a>
        </div>
    </div>
</div>

<?php } ?>

</div>
</div>