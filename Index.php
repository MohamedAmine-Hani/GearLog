<?php

require "config/db.php";
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$sql="Select assets.id, assets.serial_number, assets.device_name, assets.price, assets.status,categories.name
		as categorie from assets 
		join categories on assets.category_id=categories.id 
		WHERE device_name LIKE :search OR serial_number LIKE :search";
$stmt=$connexion->prepare($sql);
$stmt->execute(['search' => "%$search%"]);
$materiels = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = $connexion->query("SELECT SUM(price) as total FROM assets")->fetch();
?>

		<title>Gestion Matériels</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Liste des Materiels </h2>
	<p>la valeur total  : <strong><?= $total['total'] ?? 0 ?> MAD</strong></p>
	<form method="GET" class="mb-3">
    <input type="text" name="search" placeholder="Recherche..." class="form-control">
</form>

    <a href="add.php" class="btn btn-primary mb-3">+ Ajouter</a>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
			<tr>
				<th>ID</th>
				<th>Serial Number</th>
				<th>Device Name </th>
				<th>Price</th>
				<th>Statu</th>
				<th>Categorie</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($materiels as $m): ?>
			<tr>
				<td><?=$m['id'] ?></td>
				<td><?=htmlspecialchars ($m['serial_number']) ?></td>
				<td><?=$m['device_name'] ?></td>
				<td><?=$m['price'] ?></td>
				   <td style="color:
        <?= $m['status']=='Under Repair'?'red':($m['status']=='Deployed'?'green':'black') ?>">
        <?= $m['status'] ?>
    </td>
				<td><?= htmlspecialchars($m['categorie']) ?></td>
				<td>
        <a href="modifier.php?id=<?= $m['id'] ?>" class="btn btn-warning">Edit</a>
        <a href="delete.php?id=<?= $m['id'] ?>" class="btn btn-danger"onclick="return confirm('Voulez-vous vraiment supprimer ce matériel ?');">
   Delete
</a>
    </td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	