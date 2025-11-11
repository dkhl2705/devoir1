<?php
session_start();
require 'connect.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user'])){
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté']);
    exit;
}

$user_id = $_SESSION['user']['id'] ?? null;
$product_id = $_POST['product_id'] ?? null;
$taille = $_POST['taille'] ?? 'M';
$quantite = 1;

if(!$product_id){
    echo json_encode(['success' => false, 'message' => 'Produit invalide']);
    exit;
}

// Vérifie si le produit existe déjà dans le panier
$stmt = $pdo->prepare("SELECT * FROM cart_items WHERE user_id=? AND product_id=? AND taille=?");
$stmt->execute([$user_id, $product_id, $taille]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

if($existing){
    // Augmente la quantité
    $stmt = $pdo->prepare("UPDATE cart_items SET quantite=quantite+1 WHERE id=?");
    $stmt->execute([$existing['id']]);
} else {
    // Ajoute le produit
    $stmt = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantite, taille) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $product_id, $quantite, $taille]);
}

// Compteur du panier
$stmt = $pdo->prepare("SELECT SUM(quantite) as total FROM cart_items WHERE user_id=?");
$stmt->execute([$user_id]);
$total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

echo json_encode(['success'=>true, 'message'=>'Produit ajouté au panier', 'count'=>$total]);
