<?php
require_once 'db.php'; 

// --- 1. TRAITEMENT DE LA MISE À JOUR (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id']; $nom = $_POST['nom']; $prenom = $_POST['prenom'];
    $age = $_POST['age']; $sexe = $_POST['sexe']; 
    
    $stmt = $pdo->prepare("UPDATE utilisateur SET nom = ?, prenom = ?, age = ?, sexe = ? WHERE id = ?");
    $stmt->execute([$nom, $prenom, $age, $sexe, $id]);
    
    header("Location: index.php");
    exit;
} 

// --- 2. AFFICHAGE DU FORMULAIRE PRÉ-REMPLI (GET) ---
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { header("Location: index.php"); exit; }
$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT id, nom, prenom, age, sexe FROM utilisateur WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html><body>
    <form method="POST" action="modifier.php">
        <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
        Nom: <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required><br>
        Prénom: <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required><br>
        Âge: <input type="text" name="age" value="<?= htmlspecialchars($user['age']) ?>" required><br>
        Sexe: <input type="text" name="sexe" value="<?= htmlspecialchars($user['sexe']) ?>" required><br>
        <button type="submit">Enregistrer</button>
        <a href="index.php">Annuler</a>
    </form>
</body></html>
