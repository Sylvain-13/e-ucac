<?php
include("db.php");
session_start();

if (isset($_POST['submit'])) {
    // Récupérer l'identifiant et le mot de passe
    $id = mysqli_real_escape_string($conn, $_POST['idusers']);
    $mdp = $_POST['pass'];

    // Vérifier si l'utilisateur existe dans la base de données
    $sql = "SELECT * FROM users WHERE idusers = ? AND access = 'acces'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // Vérifier le mot de passe avec password_verify()
        if (password_verify($mdp, $row['pass'])) {
            $_SESSION['idusers'] = $row['idusers'];

            // Rediriger en fonction du statut de l'utilisateur
            if ($row['statut'] == 'etudiant') {
                header('location:etudiant.php');
            } elseif ($row['statut'] == 'admin') {
                header('location:admin.php');
            } else {
                echo "<script>alert('Statut utilisateur invalide.');</script>";
            }
        } else {
            echo "<script>alert('Mot de passe incorrect !');</script>";
        }
    } else {
        echo "<script>alert('Identifiant ou compte inexistant.');</script>";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e_ucac</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bodyconn">
    <div class="pourrien"></div>
    <section id="pageconnect">
    <div class="box">
       
        <form action="" Method="POST" autocomplete="off">
            <h2>Connectez-vous</h2>
            <div class="input-box">
                <input type="text" required="required" name="idusers" id="username">
                <span>Identifiant</span>
                <i></i>
            </div>
            <div class="input-box">
                <input type="password" required="required" name="pass" id="password">
                <span>Mot de passe</span>
                <i></i>
            </div>

            <input id="conn_button" type="submit" name="submit" value="Connexion">
        </form>
    </div>
    </section>

    <div class="pourrien"></div>

    <footer id="pied_page_conn">
        <p>
        <a href="https://ucac-icy.net/" target="_blank">Site de l'universite</a><br>
        Telephone: +237 667 678 668<br>
        Yaounde<br>
        Au service de la justice et de la vérité.
        </p>
    </footer>

    <script src="script.js"></script>
</body>
</html>