<?php
    include("db.php");
    session_start();

    if (isset($_GET['CODEFIL'])){
        $id=$_GET['CODEFIL'];
    
        $r_supp = "UPDATE filiere 
                    set access='inactif'
                    where CODEFIL='$id'";
    }

    if (isset($_GET['CODEETAB'])){
        $id=$_GET['CODEETAB'];
    
        $r_supp = "UPDATE etablissement 
                    set access='inactif'
                    where CODEETAB='$id'";
    }

    if (isset($_GET['MATRICULE'])){
        $id=$_GET['MATRICULE'];
    
        $r_supp = "UPDATE etudiant
                    set access='inactif'
                    where MATRICULE='$id'";
    }

    if (isset($_GET['IDENSEIGNANT'])){
        $id=$_GET['IDENSEIGNANT'];
    
        $r_supp = "UPDATE enseignant 
                    set access='inactif'
                    where IDENSEIGNANT='$id'";
    }

    if(isset($_POST['Oui'])){
        $supp = mysqli_query($conn, $r_supp);

        if(isset($_GET['MATRICULE']) xor  isset($_GET['IDENSEIGNANT'])){
            $r_supp_user = "UPDATE users
                    set access='inactif'
                    where CODEFIL='$id'";
            $supp = mysqli_query($conn, $r_supp_user);
        }
        header("Location: admin.php");
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Stylesheet" href="style.css">
    <title>Supprimer</title>
</head>
<body >
    <div class="supp">
        <form action="" method="POST" class="suppform">
            <img src="img/del.png" alt="">
            <p>Etes vous sure de vouloir realiser cette action ?</p>
            <div id="accept">
                <a href="admin.php"><button>Non</button></a>
                <input type="submit" name="Oui" value="Oui">
            </div>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>