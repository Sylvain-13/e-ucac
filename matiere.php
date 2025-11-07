<?php
include("db.php");
session_start();

// Requêtes pour récupérer les données nécessaires
$ue_query = "SELECT * FROM ue WHERE access='visible'";
$ue = mysqli_query($conn, $ue_query);

$semestre_query = "SELECT * FROM semestre";
$semestre = mysqli_query($conn, $semestre_query);

$prof_query = "SELECT * FROM enseignant WHERE access='visible'";
$prof = mysqli_query($conn, $prof_query);

// Vérification si le formulaire est soumis
if (isset($_POST['submit'])) {
    $code = mysqli_real_escape_string($conn, $_POST["CODEMAT"]);
    $codeue = mysqli_real_escape_string($conn, $_POST["CODEUE"]);
    $sem = mysqli_real_escape_string($conn, $_POST["CODESEMESTRE"]);
    $nom = mysqli_real_escape_string($conn, $_POST["NOMMAT"]);
    $enseignant = mysqli_real_escape_string($conn, $_POST["IDENSEINGNANT"]);
    echo "idens: ".$enseignant;
    
    $credit = mysqli_real_escape_string($conn, $_POST["CREDIT"]);

    // Vérifier si la matière existe déjà
    $check_query = "SELECT * FROM matiere WHERE CODEMAT = '$code'";
    $result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('La matière existe déjà !');</script>";
    } else {
        // Calcul des heures en fonction du crédit
        switch ($credit) {
            case 1: $heure = 12; break;
            case 2: $heure = 24; break;
            case 3: $heure = 32; break;
            case 4: $heure = 40; break;
            default: $heure = 0; break;
        }

        // Insertion dans la base de données
        $insert_query = "INSERT INTO matiere (CODEMAT, IDENSEINGNANT, CODEUE, CODESEMESTRE, NOMMAT, HEURES, CREDIT) 
                         VALUES ('$code', '$enseignant', '$codeue', '$sem', '$nom', '$heure', '$credit')";

        if (mysqli_query($conn, $insert_query)) {
            echo "<script>alert('Matière ajoutée avec succès !');</script>";
            header("Location: admin.php");
            exit();
        } else {
            die("Erreur lors de l'ajout :". mysqli_error($conn));
            //echo "<script>alert('Erreur lors de l\'ajout : " . mysqli_error($conn) . "');</script>";
        }
    }
}

// Fermer la connexion
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter une nouvelle Matiere</title>
</head>
<body>
<div class="form-container">
    <legend>Ajouter une nouvelle Matiere</legend>
    <form action="" method="POST" class="allform">

        <label>Code de la Matiere :</label>
        <input type="text" name="CODEMAT" required>

        <label>Nom de la matiere :</label>
        <input type="text" name="NOMMAT" required>

        <div id="code_niveau">
            <div>
                <label>Unite d'enseignement :</label>
                <select name="CODEUE" class="selectn">
                <?php
                    if (mysqli_num_rows($ue) > 0) {
                        while ($row = mysqli_fetch_assoc($ue)) {
                            echo "<option value='".$row["CODEUE"]."'>".$row["CODEUE"]."</option>";
                        }
                    }
                ?>
                </select>
            </div>

            <div>
                <label>Semestre :</label>
                <select name="CODESEMESTRE" class="selectn">
                <?php
                    if (mysqli_num_rows($semestre) > 0) {
                        while ($row = mysqli_fetch_assoc($semestre)) {
                            echo "<option value='" . $row["CODESEMESTRE"] . "'>" . $row["CODESEMESTRE"] . "</option>";
                        }
                    }
                ?>
                </select>
            </div>
        </div>

        <label>Enseignant :</label>
        <?php
            if (mysqli_num_rows($prof) > 0) {
                echo "<select name='IDENSEINGNANT' class='selectn'>";
                while ($row = mysqli_fetch_assoc($prof)) {
                    echo "<option value='" . $row["IDENSEINGNANT"] . "'>" . $row["NOMENS"] . "</option>";
                }
                echo "</select>";
            }else{
                echo"<input type='text' name='IDENSEINGNANT' value='' readonly>";
            }
        ?>
        
        <label>Credit de la matiere :</label>
        <input type="number" name="CREDIT" max="4" min="1" step="1" required>

        <input type="submit" name="submit" value="Ajouter">
    </form>
</div>

<script src="script.js"></script>
</body>
</html>