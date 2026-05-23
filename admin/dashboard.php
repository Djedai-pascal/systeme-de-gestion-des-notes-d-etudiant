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
    <h2 style="color: var(--blue-trans); margin-bottom: 10px;">Tableau de Bord Administratif</h2>
    <p style="color: var(--blue-muted);">Bienvenue dans l'espace de gestion de ScholarISIM</p>
    
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 40px;">
        
        <a href="ajouter_etudiant.php" style="text-decoration: none; color: var(--blue-trans); width: 250px; padding: 30px; background: var(--white); border: 2px solid var(--blue-muted); border-radius: 15px; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 40px; margin-bottom: 15px;">👥</div>
            <h3 style="margin: 0; color: var(--blue-trans);">Étudiants</h3>
            <p style="font-size: 0.9em; color: var(--blue-muted);">Inscrire de nouveaux élèves dans la base de données.</p>
        </a>

        <a href="ajouter_ue.php" style="text-decoration: none; color: var(--blue-trans); width: 250px; padding: 30px; background: var(--white); border: 2px solid var(--blue-muted); border-radius: 15px; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 40px; margin-bottom: 15px;">📚</div>
            <h3 style="margin: 0; color: var(--blue-trans);">Matières (UE)</h3>
            <p style="font-size: 0.9em; color: var(--blue-muted);">Ajouter des unités d'enseignement au programme.</p>
        </a>

        <a href="ajouter_note.php" style="text-decoration: none; color: var(--white); width: 250px; padding: 30px; background: var(--blue-trans); color: var(--white); border-radius: 15px; transition: 0.3s; box-shadow: 0 4px 12px rgba(0,0,0,0.12);">
            <div style="font-size: 40px; margin-bottom: 15px;">✍️</div>
            <h3 style="margin: 0; color: var(--white);">Saisie des Notes</h3>
            <p style="font-size: 0.9em; color: var(--blue-muted);">Enregistrer les notes de CC, d'examen ou de rattrapage.</p>
        </a>

    </div>

    <div style="margin-top: 50px;">
        <a href="../logout.php" style="color: var(--blue-trans); font-weight: bold; text-decoration: none;">Déconnexion sécurisée</a>
    </div>
</div>

<?php include('../includes/footer.php'); ?>