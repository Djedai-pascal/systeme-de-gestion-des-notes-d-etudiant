<?php 
session_start();
// Sécurité : Vérification de la session admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php?mode=login_admin");
    exit();
}

require_once('../includes/db_config.php');
include('../includes/header.php'); 
?>

<div style="text-align: center; padding: 40px;">
    <h2 style="color: #003366; margin-bottom: 10px;">Tableau de Bord Administratif</h2>
    <p style="color: #666;">Bienvenue dans l'espace de gestion de ScholarISIM</p>
    
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 40px;">
        
        <a href="ajouter_etudiant.php" style="text-decoration: none; color: #333; width: 250px; padding: 30px; background: #fff; border: 2px solid #eee; border-radius: 15px; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <div style="font-size: 40px; margin-bottom: 15px;">👥</div>
            <h3 style="margin: 0; color: #003366;">Étudiants</h3>
            <p style="font-size: 0.9em; color: #777;">Inscrire de nouveaux élèves dans la base de données.</p>
        </a>

        <a href="ajouter_ue.php" style="text-decoration: none; color: #333; width: 250px; padding: 30px; background: #fff; border: 2px solid #eee; border-radius: 15px; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <div style="font-size: 40px; margin-bottom: 15px;">📚</div>
            <h3 style="margin: 0; color: #003366;">Matières (UE)</h3>
            <p style="font-size: 0.9em; color: #777;">Ajouter des unités d'enseignement au programme.</p>
        </a>

        <a href="ajouter_note.php" style="text-decoration: none; color: #333; width: 250px; padding: 30px; background: #003366; color: white; border-radius: 15px; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
            <div style="font-size: 40px; margin-bottom: 15px;">✍️</div>
            <h3 style="margin: 0; color: #fff;">Saisie des Notes</h3>
            <p style="font-size: 0.9em; color: #ddd;">Enregistrer les notes de CC, d'examen ou de rattrapage.</p>
        </a>

    </div>

    <div style="margin-top: 50px;">
        <a href="../logout.php" style="color: #dc3545; font-weight: bold; text-decoration: none;">Déconnexion sécurisée</a>
    </div>
</div>

<?php include('../includes/footer.php'); ?>