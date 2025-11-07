<?php
    include("db.php");
    session_start();
    
    if(isset($_GET['CODEFIL'])){
        $code = $_GET['CODEFIL'];
        $etab = "SELECT * FROM FILIERE where access='visible' AND CODEFIL='$code'";
        $filiere = mysqli_query($conn , $etab);
        
    }

    if (isset($_POST['submit'])) {
        $nom = mysqli_real_escape_string($conn, $_POST["NOMETAB"]);
        $description = mysqli_real_escape_string($conn, $_POST["DESCRIPTIONETAB"]);
        $nb = $_POST["NBNIVEAU"];

        $sql = "UPDATE etablissement 
                set NOM_FILIERE='$nom',
                    DESCRIPTIONFIL='$description',
                    NBNIVEAU='$nb'
                where CODEFIL='$code'";

        if (mysqli_query($conn, $sql)) {
    
            echo "<script>alert('Modifié avec succès !');</script>";
            header("Location: admin.php");
            exit;
        } else {
            echo "<script>alert('Erreur lors de la modification.');</script>";
            header("Location: admin.php");
            exit;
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
    <title>Modifier un etablissement</title>
</head>
<body>
    
<div class="form-container">
    <legend>Modifier un etablissement</legend>
    <form action="" method="POST" class="allform">

    <?php
        if(isset($filiere) && mysqli_num_rows($filiere)>0){
            while($row=mysqli_fetch_assoc($filiere)){
                echo "<label>Code :</label>
                <input type='text' name='CODEFIL' value='".htmlspecialchars($row["CODEFIL"])."' disabled>";
            
                echo "<label>Code etablissement :</label>
                    <input type='text' name='CODEETAB' value='".$row["CODEETAB"]."' disabled>";
                
                echo "<label>Nom :</label>
                    <input type='text' name='NOM_FILIERE' value='".$row["NOM_FILIERE"]."'>";

                echo "<label>Nombre de niveau :</label>
                    <input type='number' name='NBNIVEAU' value='".$row["NBNIVEAU"]."' max='5'min='3' step='2' >";
                
                echo "<label>Description :</label>
                    <textarea name='DESCRIPTIONFIL' value='".htmlspecialchars($row["DESCRIPTIONFIL"])."'></textarea>";
            }
           
        }
    ?>

    <input type="submit" name="submit" value="Modifier">
        
    </form>

        </div>
        <script src="script.js"></script>
</body>
</html>