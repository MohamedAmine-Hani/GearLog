<?php
require "config/db.php";

$stmt = $connexion->prepare("SELECT * FROM categories");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO assets (serial_number, device_name, price, status, category_id)
            VALUES (:serial, :name, :price, :status, :category)";
    
    $stmt = $connexion->prepare($sql);
    $stmt->execute([
        'serial' => $_POST['serial'],
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'status' => $_POST['status'],
        'category' => $_POST['category']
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
        <h3 class="mb-3">Ajouter un matériel</h3>

        <form method="POST">
            <div class="mb-3">
                <label>Serial</label>
                <input type="text" name="serial" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="name" class="form-control">
            </div>
            <div class="mb-3">
                <label>Price</label>
                <input type="text" name="price" class="form-control">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option>Deployed</option>
                    <option>Available</option>
                    <option>Under Repair</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Catégorie</label>
                <select name="category" class="form-control">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="btn btn-success">Ajouter</button>
            <a href="index.php" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</div>

</body>
</html>