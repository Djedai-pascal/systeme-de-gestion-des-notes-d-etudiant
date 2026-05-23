<?php 
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: ../index.php?mode=login_admin"); exit(); }
require_once('../includes/db_config.php');
include('../includes/header.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = htmlspecialchars($_POST['code_ue']);
    $intitule = htmlspecialchars($_POST['intitule']);
    $credit = intval($_POST['credits']);

    try {
        $sql = "INSERT INTO MATIERE (Code_UE, Intitule_UE, Credit) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$code, $intitule, $credit]);
        $message = "<p style='color: var(--yellow-trans); font-weight:bold;'>L'UE $code ($intitule) a été ajoutée !</p>";
    } catch (Exception $e) {
        $message = "<p style='color: var(--blue-trans);'>Erreur : Ce code UE existe déjà.</p>";
    }
}
?>

<div style="max-width: 500px; margin: 30px auto; background: var(--white); padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.04);">
    <h2 style="color: var(--yellow-trans); text-align: center;">Ajouter une Matière (UE)</h2>
    <?php echo $message; ?>

    <form method="POST" style="margin-top: 20px;">
        <label>Code UE :</label>
        <input type="text" name="code_ue" placeholder="Ex: IGL102" required style="width:100%; padding:10px; margin:10px 0; border: 1px solid var(--blue-muted); border-radius: 5px;">

        <label>Intitulé de la matière :</label>
        <input type="text" name="intitule" placeholder="Ex: Algorithmique" required style="width:100%; padding:10px; margin:10px 0; border: 1px solid var(--blue-muted); border-radius: 5px;">

        <label>Nombre de crédits :</label>
        <input type="number" name="credits" min="1" max="10" required style="width:100%; padding:10px; margin:10px 0; border: 1px solid var(--blue-muted); border-radius: 5px;">

        <button type="submit" style="width:100%; padding:12px; background: var(--yellow-trans); color: var(--white); border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 15px;">
            Ajouter au programme
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="dashboard.php" style="color: var(--blue-muted); text-decoration: none;">← Retour a la selection</a>
    </div>
</div>

<?php include('../includes/footer.php'); ?>