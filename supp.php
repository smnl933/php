<?php
// Fichier : supp.php
require_once 'db.php'; // Charge la variable $pdo

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id = (int)$_GET['id'];
    
    // Requête DELETE sécurisée avec $pdo
    $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id = ?");
    $stmt->execute([$id]); 
}

// Redirection vers la page de liste
header("Location: index.php");
exit;
?>
