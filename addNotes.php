<?php
    session_start();
    
    include("db.php");

    if (isset($_GET['CODEFIL']) && isset($_GET['CODENIVEAU']) && isset($_GET['CODEMAT'])) {
        $filiere = mysqli_real_escape_string($conn, $_GET['CODEFIL']);
        $niveau = mysqli_real_escape_string($conn, $_GET['CODENIVEAU']);
        $codemat = mysqli_real_escape_string($conn, $_GET['CODEMAT']);

        // Récupérer la liste des étudiants
        $stud = "SELECT * FROM etudiant WHERE access='visible' AND CODEFIL='$filiere' AND CODENIVEAU='$niveau'";
        $students = mysqli_query($conn, $stud);

        // Récupérer la matière
        $mat = "SELECT * FROM matiere WHERE CODEMAT='$codemat'";
        $sem = mysqli_query($conn, $mat);
        $matiere_info = mysqli_fetch_assoc($sem); // Récupérer les informations de la matière
    }

    // Traitement pour ajouter les notes
    if (isset($_POST['submit'])) {
        $date_note = mysqli_real_escape_string($conn, $_POST['DATENOTE']);
        $matricules = $_POST['MATRICULE']; // Tableau des matricules
        $notes = $_POST['NOTE']; // Tableau des notes
        $codemat = mysqli_real_escape_string($conn, $_POST['CODEMAT']);
        $semestre = mysqli_real_escape_string($conn, $_POST['CODESEMESTRE']);
        $nom = mysqli_real_escape_string($conn, $_POST['NOMMAT']);

        foreach ($_POST["MATRICULE"] as $key => $matricule) {
            $note = $_POST["NOTE"][$key];
            $date_note = $_POST["DATENOTE"];
            
            // Vérifier si une note existe déjà
            $check_query = "SELECT * FROM evaluation WHERE MATRICULE = '$matricule' AND CODEMAT = '$codemat'";
            $check_result = mysqli_query($conn, $check_query);
            
            if (mysqli_num_rows($check_result) > 0) {
                // Mettre à jour la note existante
                $update_query = "UPDATE evaluation SET NOTE = '$note', DATENOTE = '$date_note' 
                                 WHERE MATRICULE = '$matricule' AND CODEMAT = '$codemat'";
                mysqli_query($conn, $update_query);
            } else {
                // Insérer une nouvelle note
                $insert_query = "INSERT INTO evaluation (MATRICULE, CODEMAT, CODESEMESTRE, CREDIT, NOTE, DATENOTE) 
                                 VALUES ('$matricule', '$codemat', '$semestre', '".$matiere_info["CREDIT"]."', '$note', '$date_note')";
                mysqli_query($conn, $insert_query);
            }

        }//die("Erreur : " . mysqli_error($conn));
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter les notes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="index">
    <fieldset>
        <legend>Liste des Étudiants</legend>
        <form method="POST" action="">
            <table border="1" class="listes">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Noms</th>
                        <th>Prénoms</th>
                        <th>Code de la Matière</th>
                        <th>Matière</th>
                        <th>Semestre</th>
                        <th>Note /20</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($students) > 0) {
                        while ($row = mysqli_fetch_assoc($students)) {
                            echo "<tr>";
                            echo "<td><input type='hidden' name='MATRICULE[]' value='".$row["MATRICULE"]."'>".$row["MATRICULE"]."</td>";
                            echo "<td>".$row["NOMS"]."</td>";
                            echo "<td>".$row["PRENOM"]."</td>";
                            echo "<td><input type='hidden' name='CODEMAT' value='".$matiere_info["CODEMAT"]."'>".$matiere_info["CODEMAT"]."</td>";
                            echo "<td><input type='hidden' name='NOMMAT' value='".$matiere_info["NOMMAT"]."' readonly>".$matiere_info["NOMMAT"]."</td>";
                            echo "<td><input type='hidden' name='CODESEMESTRE' value='".$matiere_info["CODESEMESTRE"]."'>".$matiere_info["CODESEMESTRE"]."</td>";
                            echo "<td><input type='number' name='NOTE[]' min='0' max='20' step='0.25' required></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Aucun étudiant trouvé.</td></tr>";
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">
                            <label>Date de la Note :</label>
                            <input type="date" name="DATENOTE" required>
                        </td>

                        <td colspan="3">
                            <input type="submit" name="submit" value="Ajouter les notes">
                        </td>
                    </tr>
                </tfoot>
            </table>
        </form>
    </fieldset>
</body>
</html>