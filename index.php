<?php
require 'db.php';
$utilisateur =$pdo->query("SELECT * FROM utilisateur")->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>tableau</title>
</head>
<body>
    <h1>formulaire d'inscription</h1>

    <form action="insert.php" method="POST">
        
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" placeholder="Entrez votre nom" required><br><br>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" placeholder="Entrez votre prénom" required><br><br>

        <label for="age">Âge :</label>
        <input type="number" id="age" name="age" placeholder="Entrez votre âge" required><br><br>

        <label for="sexe">Sexe :</label>

        <select name="sexe" id="sexe" required>
            <option value="">-- Sélectionnez --</option>
            <option value="Homme">Homme</option>
            <option value="Femme">Femme</option>
            <option value="Autre">Autre</option>
        </select><br><br>


        <input type="submit" name="ajouter" value="Ajouter">
    </form>


    <hr>
    
    <h2>Liste des utilisateurs enregistrés</h2>

    <table>
        <thead>
            <tr>
                <td>id</td>
                <td>Nom</td>
                <td>Prénom</td>
                <td>Âge</td>
                <td>Sexe</td>
                <td>modif,supp</td>
            </tr>
        </thead>
       <tbody>
    <?php foreach ($utilisateur as $user): ?>
    <tr>
        <td><?= htmlspecialchars($user['id']) ?></td>
        <td><?= htmlspecialchars($user['nom']) ?></td>
        <td><?= htmlspecialchars($user['prenom']) ?></td>
        <td><?= htmlspecialchars($user['age']) ?></td>
        <td><?= htmlspecialchars($user['sexe']) ?></td>  
    <td>
        <a href="modifier.php?id=<?= $user['id'] ?>">Modifier</a>
        |
        <a href="supp.php?id=<?= $user['id'] ?>"
           onclick="return confirm('Supprimer cet utilisateur ?')">
           Supprimer
        </a>
    </td>
</tr> 
    <?php endforeach; ?>
</tbody>
</table>
</body>
</html>
