<?php
    session_start();
    $id=$_SESSION['idusers'];

    include("db.php");

    if (isset($_POST['submit'])) {
        $pass = mysqli_real_escape_string($conn, $_POST["pass"]);
        $cpass = mysqli_real_escape_string($conn, $_POST["cpass"]);

        if($pass != $cpass){
            die("Entrez le meme mot de passe !");
        }else{

            $pass = password_hash($pass, PASSWORD_DEFAULT);
            $insert = "UPDATE users SET pass = '$pass' 
                            WHERE idusers = '$id'";
            
            if(mysqli_query($conn,$insert)){
                header('location:connexion.php');
            }
            else{
                echo "Error: ".msqli_error($conn);
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href = "style.css">
    <title>Changer de mot de passe</title>
</head>
<body>
    
<div class="form-container">
    <legend>Changer de mot de passe</legend>
    <form action="" method="POST" class="allform">
        <label>Nouveau mot de passe :</label>
        <input type="text" name="pass" required>

        <label>Confirmer votre mot de passe:</label>
        <input type="text" name="cpass" required>


        <input type="submit" name="submit" value="Modifier">
        
    </form>

</div>

        <script src="script.js"></script>
</body>
</html>