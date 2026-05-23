<?php 
// 1. Démarrage de la session pour "se souvenir" de l'admin
session_start();
require_once('includes/db_config.php'); 
include('includes/header.php'); 

$erreur = "";

// 2. Traitement du formulaire de connexion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifiant = $_POST['identifiant'];
    $mdp = $_POST['password'];

    // On cherche l'admin dans la base de données
    $sql = "SELECT * FROM ADMIN WHERE Identifiant = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$identifiant]);
    $user = $stmt->fetch();

    // Vérification simplifiée (pour mon 1er projet)
    if ($user && $mdp === $user['Mot_de_Passe']) {
        $_SESSION['admin_id'] = $user['ID_Admin'];
        $_SESSION['admin_nom'] = $user['Nom_Admin'];
        header("Location: admin/dashboard.php"); // On le redirige vers la saisie
        exit();
    } else {
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}
?>

<div style="max-width: 400px; margin: 50px auto; padding: 20px; background: var(--white); border-radius: 8px; border: 1px solid var(--blue-muted);">
    <h2 style="text-align: center; color: var(--blue-trans);">Connexion Admin</h2>
    
    <?php if($erreur) echo "<p style='color: var(--blue-trans); text-align:center;'>$erreur</p>"; ?>

    <form method="POST">
        <label>Identifiant :</label>
        <input type="text" name="identifiant" required style="width: 100%; padding: 10px; margin: 10px 0;">
        
        <label>Mot de passe :</label>
        <input type="password" name="password" required style="width: 100%; padding: 10px; margin: 10px 0;">
        
        <button type="submit" style="width: 100%; padding: 10px; background: var(--blue-trans); color: var(--white); border: none; cursor: pointer;">
            Se connecter
        </button>
    </form>
</div>

<?php include('includes/footer.php'); ?>