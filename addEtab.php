<?php
    session_start();

    include("db.php");

    if (isset($_POST['submit'])) {
        $code = mysqli_real_escape_string($conn, $_POST["CODEETAB"]);
        $code = mb_strtoupper($code, 'UTF-8');
        $nom = mysqli_real_escape_string($conn, $_POST["NOMETAB"]);
        $description = mysqli_real_escape_string($conn, $_POST["DESCRIPTIONETAB"]);
    
        $select = "SELECT * FROM etablissement WHERE CODEETAB = '$code'";
        $result = mysqli_query($conn, $select);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('L'etablissement existe déjà !');</script>";
        } else {
            $sql = "INSERT INTO etablissement (CODEETAB, NOMETAB, DESCRIPTIONETAB)
                    VALUES ('$code', '$nom', '$description')";

            if (mysqli_query($conn, $sql)) {
        
                echo "<script>alert('Ajouté avec succès !');</script>";
                header("Location: admin.php");
                
            } else {
                echo "<script>alert('Erreur lors de l'ajout.');</script>";
            }
        }
    }
    mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href = "style.css">
    <title>Ajouter un nouvel etablissement</title>
</head>
<body>
    
<div class="form-container">
    <legend>Ajouter un nouvel etablissement</legend>
    <form action="" method="POST" class="allform">
        
        <label>Code :</label>
        <input type="text" name="CODEETAB" required>
                
        <label>Nom complet :</label>
        <input type="text" name="NOMETAB" required>

        <label>Description :</label>
        <textarea placeholder="Description de l'etablissement: Facultatif" name="DESCRIPTIONETAB"></textarea>

        <input type="submit" name="submit" value="Ajouter">
        
    </form>

        </div>
        <script src="script.js"></script>
</body>
</html>