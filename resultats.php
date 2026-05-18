<?php 
// 1. Activation du rapport d'erreurs pour le débogage
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Inclusion des composants nécessaires
require_once('includes/db_config.php'); 
include('includes/header.php'); 

// 3. Récupération et sécurisation du matricule envoyé par l'accueil
$mat = isset($_GET['matricule']) ? htmlspecialchars($_GET['matricule']) : '';

if (!empty($mat)) {
    try {
        // Requête SQL avec jointures pour obtenir le nom de l'étudiant et ses notes
        $sql = "SELECT e.Nom, e.Prenom, n.Note_Valeur, m.Intitule_UE, n.Type_Eval 
                FROM ETUDIANT e 
                JOIN NOTE n ON e.Matricule = n.Matricule_Etudiant 
                JOIN MATIERE m ON n.Code_UE = m.Code_UE 
                WHERE e.Matricule = ?";
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$mat]);
        $resultats = $stmt->fetchAll();

        if ($resultats) {
            echo "<div style='padding: 20px;'>";
            echo "<h2 style='color: #003366;'>Bulletin de : " . $resultats[0]['Prenom'] . " " . $resultats[0]['Nom'] . "</h2>";
            echo "<p>Matricule : <strong>$mat</strong></p>";
            
            echo "<table border='1' style='width:100%; border-collapse: collapse; margin-top: 20px; background: white;'>
                    <thead style='background: #003366; color: white;'>
                        <tr>
                            <th style='padding: 10px;'>Matière</th>
                            <th>Type</th>
                            <th>Note / 20</th>
                        </tr>
                    </thead>
                    <tbody>";
            
            $somme = 0;
            $nb_notes = 0;

            foreach ($resultats as $ligne) {
                echo "<tr>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$ligne['Intitule_UE']}</td>
                        <td style='text-align: center; border: 1px solid #ddd;'>{$ligne['Type_Eval']}</td>
                        <td style='text-align: center; border: 1px solid #ddd; font-weight: bold;'>{$ligne['Note_Valeur']}</td>
                      </tr>";
                $somme += $ligne['Note_Valeur'];
                $nb_notes++;
            }
            
            $moyenne = $somme / $nb_notes;
            $couleur_moyenne = ($moyenne >= 10) ? "green" : "red";

            echo "</tbody></table>";
            echo "<div style='margin-top: 20px; padding: 15px; background: #f9f9f9; border-left: 5px solid $couleur_moyenne;'>";
            echo "<h3>Moyenne Générale : <span style='color: $couleur_moyenne;'>" . number_format($moyenne, 2) . " / 20</span></h3>";
            echo "</div></div>";
            
        } else {
            echo "<p style='color: red; text-align: center; margin-top: 50px;'>Désolé, aucun résultat trouvé pour le matricule <strong>$mat</strong>.</p>";
        }
    } catch (Exception $e) {
        echo "Erreur lors de la récupération des données : " . $e->getMessage();
    }
} else {
    echo "<p style='text-align: center; margin-top: 50px;'>Veuillez saisir un matricule valide sur la page d'accueil.</p>";
}
?>

<div style="text-align: center; margin-top: 30px;">
    <a href="index.php" style="text-decoration: none; color: #003366; font-weight: bold;">← Retour à la recherche</a>
</div>

<?php include('includes/footer.php'); ?>