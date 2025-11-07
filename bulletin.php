<?php
// Connexion à la base de données
include("db.php");

session_start();

if (!isset($_GET['CODESEMESTRE'])) {
    header('location:admin.php');
    exit();
}

$matricule=$_SESSION['idusers'];
$semestre = $_GET['CODESEMESTRE'];
$note_requete = "SELECT * FROM evaluation WHERE MATRICULE='$matricule' AND CODESEMESTRE='$semestre'";
$notes = mysqli_query($conn, $note_requete);

$total_coeff = 0;
$total_points = 0;
$has_notes = false; // Vérifier si des notes existent

foreach ($notes as $matiere) {
    if (!is_null($matiere['NOTE'])) { // Vérifier si la note est renseignée
        $total_points += $matiere['NOTE'] * $matiere['CREDIT'];
        $total_coeff += $matiere['CREDIT'];
        $has_notes = true;
    }
}

$moyenne = ($has_notes && $total_coeff > 0) ? $total_points / $total_coeff : null;
$appreciation = '';

if (!is_null($moyenne)) {
    if ($moyenne >= 16) {
        $appreciation = "Très Bien";
    } elseif ($moyenne >= 14) {
        $appreciation = "Bien";
    } elseif ($moyenne >= 12) {
        $appreciation = "Assez Bien";
    } else {
        $appreciation = "Insuffisant";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin de Notes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="bulls">

    <div class="top-right">
        <form action="generate_pdf.php?SEMESTRE=<?php echo $semestre; ?>" method="post">
            <button type="submit" class="download-btn">Télécharger PDF</button>
        </form>
    </div>

    <div class="header">
        <div>
            <h2>Université Catholique</h2>
            <?php echo "<h2>".htmlspecialchars($semestre)."</h2>"; ?>
        </div>
        <div>
            <img src="img/Logocatho.png" alt="Logo Université" class="logo">
        </div>
        <div>
            <h3>Année Académique</h3>
            <p>2024 - 2025</p>
        </div>
    </div>

    <h2 style="text-align:center;">Bulletin de Notes</h2>

    <table class="bulletin">
        <tr>
            <th>Nom de la matière</th>
            <th>Code</th>
            <th>Coefficient</th>
            <th>Note</th>
        </tr>
        <?php foreach ($notes as $matiere) { ?>
            <tr>
                <td><?= htmlspecialchars($matiere['NOMMAT']) ?></td>
                <td><?= htmlspecialchars($matiere['CODEMAT']) ?></td>
                <td><?= htmlspecialchars($matiere['CREDIT']) ?></td>
                <td><?= is_null($matiere['NOTE']) ? '-' : htmlspecialchars($matiere['NOTE']) ?></td>
            </tr>
        <?php } ?>
    </table>

    <div class="footer">
        <?php if (!is_null($moyenne)) { ?>
            <p>Moyenne Générale : <?= number_format($moyenne, 2) ?> (<?= $appreciation ?>)</p>
            <p class="<?= $moyenne >= 12 ? 'admis' : 'redouble' ?>">
                <?= $moyenne >= 12 ? "Admis" : "Redouble" ?>
            </p>
            <p><? echo "Imprime le : ".("d-m-Y");?></p>
        <?php } else { ?>
            <p>Moyenne Générale : Non disponible</p>
        <?php } ?>
    </div>

</body>
</html>