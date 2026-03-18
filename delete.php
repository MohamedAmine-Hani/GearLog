<?php
require "config/db.php";

$id = $_GET['id'];

$stmt = $connexion->prepare("DELETE FROM assets WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");