<?php 
session_start();
require_once('includes/db_config.php');
include('includes/header.php');

// On récupère le mode choisi (étudiant ou admin) via l'URL
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'choix';
?>

<div class="container" style="text-align: center; margin-top: 30px;">

    <?php if ($mode == 'choix'): ?>
        <h2 style="color: #003366;">BIENVENUE SUR SCHOLARISIM</h2>
        <p>Veuillez choisir votre profil pour continuer :</p>
        <div style="display: flex; justify-content: center; gap: 30px; margin-top: 40px;">
            <a href="index.php?mode=etudiant" style="padding: 30px; background: #28a745; color: white; text-decoration: none; border-radius: 15px; width: 200px; font-weight: bold; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                🎓 ESPACE ÉTUDIANT<br><small>(Consulter mes notes)</small>
            </a>
            <a href="index.php?mode=login_admin" style="padding: 30px; background: #003366; color: white; text-decoration: none; border-radius: 15px; width: 200px; font-weight: bold; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                🔑 ESPACE ADMIN<br><small>(Gestion & Notes)</small>
            </a>
        </div>

    <?php elseif ($mode == 'etudiant'): ?>
        <h3>Portail de Consultation</h3>
        <form action="resultats.php" method="GET">
            <input type="text" name="matricule" placeholder="Entrez votre Matricule" required style="padding: 12px; width: 280px; border-radius: 5px; border: 1px solid #003366;">
            <button type="submit" style="padding: 12px 25px; background: #003366; color: white; border: none; border-radius: 5px; cursor: pointer;">Rechercher</button>
        </form>
        <br><a href="index.php?mode=choix">← Retour au menu principal</a>

    <?php elseif ($mode == 'login_admin'): ?>
        <h3>Connexion Administrateur</h3>
        <form action="login.php" method="POST" style="display: inline-block; text-align: left; background: #f9f9f9; padding: 20px; border-radius: 10px;">
            <label>Identifiant :</label><br>
            <input type="text" name="identifiant" required style="width: 250px; padding: 8px; margin-bottom: 10px;"><br>
            <label>Mot de passe :</label><br>
            <input type="password" name="password" required style="width: 250px; padding: 8px; margin-bottom: 20px;"><br>
            <button type="submit" style="width: 100%; padding: 10px; background: #003366; color: white; border: none; border-radius: 5px; cursor: pointer;">Se connecter</button>
        </form>
        <br><br><a href="index.php?mode=choix">← Retour</a>

    <?php endif; ?>

</div>

<?php include('includes/footer.php'); ?>