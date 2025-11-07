<?php
    session_start();

    include("db.php");

    $etab = "SELECT * FROM etablissement";
    $Etablissement = mysqli_query($conn , $etab);

    if (isset($_POST['submit'])) {
        $code = mysqli_real_escape_string($conn, $_POST["CODEFIL"]);
        $code = mb_strtoupper($code, 'UTF-8');
        $etab = mysqli_real_escape_string($conn, $_POST["CODEETAB"]);
        $nom = mysqli_real_escape_string($conn, $_POST["NOM_FILIERE"]);
        $description = mysqli_real_escape_string($conn, $_POST["DESCRIPTIONFIL"]);
        $niveaux = $_POST["NBNIVEAU"];
    
    
        $select = "SELECT * FROM filiere WHERE CODEFIL='$code'";
        $result = mysqli_query($conn, $select);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('La filiere existe déjà !');</script>";
        } else {
            $sql = "INSERT INTO filiere (CODEFIL, CODEETAB, NOM_FILIERE, DESCRIPTIONFIL,NBNIVEAU)
                    VALUES ('$code', '$etab', '$nom', '$description','$niveaux')";

            // $r_niveau = "SELECT * FROM niveau where CODENIVEAU LIKE 'L%' ";
            // $ensemble_niveau = mysqli_query($conn,$r_niveau);
            // $row = mysqli_fetch_assoc($ensemble_niveau);
            if($niveaux==3){
                $sql_classe = "INSERT INTO classe (CODEFIL, CODENIVEAU)
                    VALUES ('$code','Licence_1'),
                    ('$code','Licence_2'),
                    ('$code','Licence_3')";
            }else{
                $sql_classe = "INSERT INTO classe (CODEFIL, CODENIVEAU)
                    VALUES ('$code','Licence_1'),
                            ('$code','Licence_2'),
                            ('$code','Licence_3'),
                            ('$code','Master_1'),
                            ('$code','Master_2')";
            }

            if (mysqli_query($conn, $sql) && mysqli_query($conn,$sql_classe)) {
        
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
    <title>Ajouter une nouvelle Filiere</title>
</head>
<body>
    
<div class="form-container">
    <legend>Ajouter une nouvelle Filiere</legend>
    <form action="" method="POST" class="allform">
        <div id="code_niveau">
            <div>
                <label>Code :</label>
                <input type="text" name="CODEFIL" required>
            </div>

            <div>
                <label>Nombre de niveau :</label>
                <select name="CODEETAB" class="selectn">
                <?php
                    if(mysqli_num_rows($Etablissement)>0){
                        While($row=mysqli_fetch_assoc($Etablissement)){
                            echo "<option value='".$row["CODEETAB"]."'>".$row["CODEETAB"]."</option>";
                        }
                    }
                ?>
                </select>
            </div>
        </div>

        <label>Nom :</label>
        <input type="text" name="NOM_FILIERE" required>

        <label>Nombre de niveau :</label>
        <input type="radio" name="NBNIVEAU" value="3" checked>3
        <input type="radio" name="NBNIVEAU" value="5">5

        <textarea placeholder="Description de l'etablissement: Facultatif" name="DESCRIPTIONFIL"></textarea>

        <input type="submit" name="submit" value="Ajouter">
        
    </form>

        </div>

        <script src="script.js"></script>
</body>
</html>