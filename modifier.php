<?php
    include("db.php");
    session_start();

    if(isset($_GET['MATRICULE'])){
        $code = $_GET['MATRICULE'];
        $etab = "SELECT * FROM etudiant where access='visible' AND MATRICULE='$code'";
        $student = mysqli_query($conn , $etab);
        
    }

    if (isset($_POST['submit'])) {
        $nom = mysqli_real_escape_string($conn, $_POST["NOMS"]);
        $nom = mb_strtoupper($nom, 'UTF-8');

        $prenom = mysqli_real_escape_string($conn, $_POST["PRENOM"]);
        $prenom = mb_convert_case($prenom, MB_CASE_TITLE, 'UTF-8');

        $date_naissance = mysqli_real_escape_string($conn, $_POST["DATE_N"]);
        $lieu = mysqli_real_escape_string($conn, $_POST["LIEUN"]);
        $sexe = mysqli_real_escape_string($conn, $_POST["SEXE"]);
        $mail = mysqli_real_escape_string($conn, $_POST["EMAIL"]);
        $telephone = mysqli_real_escape_string($conn, $_POST["ETELEPHONE"]);

        // Vérification de l'existence de l'email
        $select = "SELECT * FROM etudiant WHERE EMAIL = '$mail'";
        $result = mysqli_query($conn, $select);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('L'email existe déjà !');</script>";
        } else {

                $sql = "UPDATE etudiant
                        set NOMS='$nom',
                            PRENOMS='$prenom',
                            DATE_N='$date_naissance',
                            LIEUN='$lieu';
                            SEXE='$sexe',
                            EMAIL='$mail'
                        where MATRICULE='$code'";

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
        if(isset($student) && mysqli_num_rows($student)>0){
            while($row=mysqli_fetch_assoc($student)){
                echo "<label>Matricule :</label>
                    <input type='text' name='MATRICULE' value='".htmlspecialchars($row["MATRICULE"])."' disabled>";

                echo "<label>Filiere :</label>
                    <input type='text' name='CODEFIL' value='".htmlspecialchars($row["CODEFIL"])."' disabled>";

                echo "<label>Nom(s) :</label>
                    <input type='text' name='NOMS' value='".htmlspecialchars($row["NOMS"])."' required>";
                
                echo "<label>Prenom(s) :</label>
                    <input type='text' name='PRENOM' value='".htmlspecialchars($row["PRENOM"])."' required>";

                echo "<label>Date de naissance :</label>
                    <input type='date' name='DATE_N' value='".htmlspecialchars($row["DATE_N"])."' required>";

                echo "<label>Lieu de naissance :</label>
                    <input type='text' name='LIEUN' value='".$row["LIEUN"]."' disabled>";
                
                echo "<label>Sexe :</label>
                    <input type='text' value='".$row["SEXE"]."' disabled>";

                echo "<label>Sexe :</label>
                    <select name='SEXE' id='sex'>
                        <option value='Homme'>Homme</option>
                        <option value='Femme'>Femme</option>
                    </select><br>";

                echo "<label>Telephone :</label>
                        <input type='number' name='ETELEPHONE' value='".$row["ETELEPHONE"]."'required>";        
                
                echo "<label>Addresse mail :</label>
                    <input type='email' name='EMAIL' value='".$row["EMAIL"]."'required>";
            }
           
        }
    ?>

    <input type="submit" name="submit" value="Modifier">
        
    </form>

</div>

<script src="script.js"></script>
</body>
</html>