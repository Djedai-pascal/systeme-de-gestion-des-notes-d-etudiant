<?php 
// 1. On sécurise l'accès (Seul l'admin connecté peut voir cette page) c'est une verification de securite
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// On aappel l'entete 
require_once('../includes/db_config.php');
include('../includes/header.php');

$message = "";

// 2. Traitement de l'ajout de note
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mat = $_POST['matricule'];
    $ue = $_POST['code_ue'];
    $note = $_POST['note'];
    $type = $_POST['type_eval'];

    try {
        $sql = "INSERT INTO NOTE (Matricule_Etudiant, Code_UE, Note_Valeur, Type_Eval) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$mat, $ue, $note, $type]);
        $message = "<p style='color: var(--yellow-trans);'>La note a été enregistrée avec succès !</p>";
    } catch (Exception $e) {
        $message = "<p style='color: var(--blue-trans);'>Erreur : Vérifiez que le matricule et l'UE existent.</p>";
    }
}
?>

<div style="max-width: 600px; margin: 20px auto; background: var(--white); padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.04);">
    <h2 style="color: var(--blue-trans);">SAISIE D'UNE NOUVELLE NOTE</h2>
    <?php echo $message; ?>

    <form method="POST">
        <label>Matricule de l'étudiant :</label>
        <input type="text" name="matricule" required placeholder="Ex: 26ISIM001" style="width:100%; padding:10px; margin:10px 0;">

        <label>Code de l'UE :</label>
        <input type="text" name="code_ue" required placeholder="Ex: IGL101" style="width:100%; padding:10px; margin:10px 0;">

        <label>Note (/20) :</label>
        <input type="number" step="0.25" name="note" min="0" max="20" required style="width:100%; padding:10px; margin:10px 0;">

        <label>Type d'évaluation :</label>
        <select name="type_eval" style="width:100%; padding:10px; margin:10px 0; border: 1px solid var(--blue-muted);">
            <option value="CC">Contrôle Continu</option>
            <option value="Examen">Examen</option>
            <option value="Rattrapage">Rattrapage</option>
        </select>

        <button type="submit" style="width:100%; padding:12px; background: var(--yellow-trans); color: var(--white); border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px;">
            Enregistrer en Base de Données
        </button>
    </form>
    
    <hr style="margin: 20px 0;">
    <a href="../logout.php" style="color: var(--blue-trans); font-weight: bold; text-decoration: none;">❌ Déconnexion</a>
</div>

<?php include('../includes/footer.php'); ?>