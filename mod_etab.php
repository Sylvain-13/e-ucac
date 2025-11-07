<?php
    include("db.php");
    session_start();
    
    if(isset($_GET['CODEETAB'])){
        $code = $_GET['CODEETAB'];
        $etab = "SELECT * FROM etablissement where access='visible' AND CODEETAB='$code'";
        $Etablissement = mysqli_query($conn , $etab);
        
    }

    if (isset($_POST['submit'])) {
        $nom = mysqli_real_escape_string($conn, $_POST["NOMETAB"]);
        $description = mysqli_real_escape_string($conn, $_POST["DESCRIPTIONETAB"]);

        $sql = "UPDATE etablissement 
                set NOMETAB='$nom',
                    DESCRIPTIONETAB='$description'
                where CODEETAB='$code'";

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
        if(isset($Etablissement) && mysqli_num_rows($Etablissement)>0){
            while($row=mysqli_fetch_assoc($Etablissement)){
                echo "<label>Code :</label>
                <input type='text' name='CODEETAB' value='".htmlspecialchars($row["CODEETAB"])."' disabled>";
            
            echo "<label>Code :</label>
                <input type='text' name='NOMETAB' value='".$row["NOMETAB"]."'>";
            
            echo "<label>Description :</label>
                <textarea name='DESCRIPTIONETAB' value='".htmlspecialchars($row["DESCRIPTIONETAB"])."'></textarea>";
            }
           
        }
    ?>

    <input type="submit" name="submit" value="Modifier">
        
    </form>

        </div>

        <script src="script.js"></script>
</body>
</html>