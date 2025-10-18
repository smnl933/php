 <?php 
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['age'])  && !empty($_POST['sexe'])) {
       
        
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $age = $_POST['age'];
        $sexe = $_POST['sexe'];
 

        try {
            // Requête préparée pour éviter les injections SQL
            $sql = "INSERT INTO utilisateur (id, nom, prenom, age, sexe) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id, $nom, $prenom, $age, $sexe]);
            
            // Redirection vers l'accueil si tout s'est bien passé
            header('Location: index.php');
            exit;
            
        } catch (PDOException $e) {
            // En cas d'erreur SQL, on affiche un message d'erreur lisible
            echo "<p style='color:red;'>Erreur lors de l'ajout dans la base de données.</p>";
            echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
            
            // Optionnel : on peut enregistrer l'erreur dans un fichier log
            // file_put_contents('erreurs.log', $e->getMessage(), FILE_APPEND);
        }
        
    } else {
        // Si des champs sont manquants ou vides
        echo "<p style='color:red;'>Tous les champs sont obligatoires.</p>";
        echo "<p><a href='index.php'>Retour</a></p>";
    }
    
} else {
    // Si quelqu'un tente d'accéder au script sans POST
    echo "<p style='color:red;'>Méthode non autorisée.</p>";
}

?>