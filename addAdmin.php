<?php
    session_start();
    
    include("db.php");

    if (isset($_POST['submit'])) {
        $code = mysqli_real_escape_string($conn, $_POST["pass"]);
        $code = password_hash($code, PASSWORD_DEFAULT);

        $nom = mysqli_real_escape_string($conn, $_POST["idusers"]);
        $statut = mysqli_real_escape_string($conn, $_POST["statut"]);

        $etab = "SELECT * FROM users where idusers='$nom'";
        $result = mysqli_query($conn , $etab);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('L'etablissement existe déjà !');</script>";
        } else {
            $sql = "INSERT INTO users (idusers, pass, statut) VALUES ('$nom', '$code', '$statut')";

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
    <title>Ajouter un utilisateur</title>
</head>
<body>
    
<div class="form-container">
    <legend>Ajouter un utilisateur</legend>
    <form action="" method="POST" class="allform">
        
        <label>Nom d'utilisateur</label>
        <input type="text" name="idusers" required>
                
        <label>Mot de passe :</label>
        <input type="text" name="pass" required>

        <label>Statut :</label>
        <input type="text" name="statut" value="admin" readonly>

        <input type="submit" name="submit" value="Ajouter">
        
    </form>

        </div>
        <script src="script.js"></script>
</body>
</html>