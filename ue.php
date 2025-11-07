<?php
    include("db.php");
    session_start();

    $etab = "SELECT * FROM filiere WHERE access='visible'";
    $filiere = mysqli_query($conn, $etab);

    $etab = "SELECT * FROM niveau";
    $niveau = mysqli_query($conn, $etab);

    if (isset($_POST['submit'])) {
        // Échapper les données pour éviter les injections SQL
        $code = mysqli_real_escape_string($conn, $_POST["CODEUE"]);
        $codefil = mysqli_real_escape_string($conn, $_POST["CODEFIL"]);
        $niv = mysqli_real_escape_string($conn, $_POST["CODENIVEAU"]);
        $nom = mysqli_real_escape_string($conn, $_POST["NOMUE"]);

        // Vérifier si l'UE existe déjà
        $select = "SELECT * FROM ue WHERE CODEUE = '$code'";
        $result = mysqli_query($conn, $select);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('L\'UE existe déjà !');</script>";
        } else {
            // Insérer une nouvelle UE
            $sql = "INSERT INTO ue (CODEUE, CODENIVEAU, CODEFIL, NOMUE) 
                    VALUES ('$code', '$codefil', '$niv', '$nom')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Ajouté avec succès !');</script>";
                header("Location: matiere.php");
                exit(); // S'assurer que rien d'autre n'est exécuté
            } else {
                echo "<script>alert('Erreur lors de l\'ajout : " . mysqli_error($conn) . "');</script>";
            }
        }
    }

    // Fermer la connexion à la base de données
    mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter une UE</title>
</head>
<body>
<div class="form-container">
    <legend>Ajouter une nouvelle UE</legend>
    <form action="" method="POST" class="allform">

        <label>Code UE :</label>
        <input type="text" name="CODEUE" required>

        <div id="code_niveau">
            <div>
                <label>Filière :</label>
                <select name="CODEFIL" class="selectn">
                <?php

                    if (mysqli_num_rows($filiere) > 0) {
                        while ($row = mysqli_fetch_assoc($filiere)) {
                            echo "<option value='" . $row["CODEFIL"] . "'>" . $row["CODEFIL"] . "</option>";
                        }
                    }
                ?>
                </select>
            </div>

            <div>
                <label>Niveau :</label>
                <select name="CODENIVEAU" class="selectn">
                <?php
                    if (mysqli_num_rows($niveau) > 0) {
                        while ($row = mysqli_fetch_assoc($niveau)) {
                            echo "<option value='" . $row["CODENIVEAU"] . "'>" . $row["CODENIVEAU"] . "</option>";
                        }
                    }
                ?>
                </select>
            </div>
        </div>

        <label>Nom UE :</label>
        <input type="text" name="NOMUE" required>

        <input type="submit" name="submit" value="Ajouter">
    </form>
</div>

<script src="script.js"></script>
</body>
</html>