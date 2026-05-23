<?php 
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../index.php?mode=login_admin"); exit(); }
require_once('../includes/db_config.php');
include('../includes/header.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mat = htmlspecialchars($_POST['matricule']);
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $sexe = $_POST['sexe'];

    try {
        $sql = "INSERT INTO ETUDIANT (Matricule, Nom, Prenom, Sexe) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$mat, $nom, $prenom, $sexe]);
        $message = "<p style='color: var(--yellow-trans); font-weight:bold;'>L'étudiant $prenom $nom a été inscrit avec succès !</p>";
    } catch (Exception $e) {
        $message = "<p style='color: var(--blue-trans);'>Erreur : Ce matricule existe déjà ou les données sont invalides.</p>";
    }
}
?>

<div style="max-width: 500px; margin: 30px auto; background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.04);">
    <h2 style="color: var(--blue-trans); text-align: center;">Inscrire un Étudiant</h2>
    <?php echo $message; ?>

    <form method="POST" style="margin-top: 20px;">
        <label>Matricule :</label>
        <input type="text" name="matricule" placeholder="Ex: 26ISIM005" required style="width:100%; padding:10px; margin:10px 0; border: 1px solid var(--blue-muted); border-radius: 5px;">

        <label>Nom :</label>
        <input type="text" name="nom" required style="width:100%; padding:10px; margin:10px 0; border: 1px solid var(--blue-muted); border-radius: 5px;">

        <label>Prénom :</label>
        <input type="text" name="prenom" required style="width:100%; padding:10px; margin:10px 0; border: 1px solid var(--blue-muted); border-radius: 5px;">

        <label>Sexe :</label>
        <select name="sexe" style="width:100%; padding:10px; margin:10px 0; border: 1px solid var(--blue-muted); border-radius: 5px;">
            <option value="M">Masculin</option>
            <option value="F">Féminin</option>
        </select>

        <button type="submit" style="width:100%; padding:12px; background: var(--blue-trans); color: var(--white); border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 15px;">
            Valider l'inscription
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="dashboard.php" style="color: var(--blue-muted); text-decoration: none;">← Retour a la selection</a>
    </div>
</div>

<?php include('../includes/footer.php'); ?>