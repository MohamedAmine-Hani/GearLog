<?php
require "config/db.php";

$id = $_GET['id'];

$data = $connexion->prepare("SELECT * FROM assets WHERE id=?");
$data->execute([$id]);
$asset = $data->fetch();

$cats = $connexion->query("SELECT * FROM categories")->fetchAll();

if($_SERVER['REQUEST_METHOD']=="POST"){
    $sql = "UPDATE assets SET serial_number=?, device_name=?, price=?, status=?, category_id=? WHERE id=?";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([
        $_POST['serial'],
        $_POST['name'],
        $_POST['price'],
        $_POST['status'],
        $_POST['category'],
        $id
    ]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="mb-3">Modifier le materiel</h3>
<form method="POST">
            <div class="mb-3">
                <label>Serial</label>
                <input type="text" name="serial" value="<?= $asset['serial_number'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="name" value="<?= $asset['device_name'] ?>" class="form-control">
            </div>
            <div class="mb-3">
                <label>Price</label>
                <input type="text" name="price" value="<?= $asset['price'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option><?= $asset['status'] ?></option>
                    <option>Deployed</option>
                    <option>Available</option>
                    <option>Under Repair</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Catégorie</label>
                <select name="category" class="form-control">
                    <?php foreach($cats as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                    <?php endforeach; ?>
                    </select>
            </div>

<button class="btn btn-success">Modifier</button>
            <a href="index.php" class="btn btn-secondary">Retour</a>
</form>
</div>
</div>

</body>
</html>