<?php
    include("db.php");
    session_start();

    $fil = "SELECT * FROM filiere";
    $filiere = mysqli_query($conn , $fil);

    $niv = "SELECT * FROM niveau";
    $niveau = mysqli_query($conn , $niv);

    //session_start();

    use PHPMailer\PHPMailer\PHPMailer;
    require_once 'traitement.php';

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
        $filiere = mysqli_real_escape_string($conn, $_POST["CODEFIL"]);
        $niveau = mysqli_real_escape_string($conn, $_POST["CODENIVEAU"]);

        // Vérification de l'existence de l'email
        $select = "SELECT * FROM etudiant WHERE EMAIL = '$mail'";
        $result = mysqli_query($conn, $select);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('L'utilisateur existe déjà !');</script>";
        } else {
            // Récupération du code établissement
            $r_etab = "SELECT * FROM filiere WHERE CODEFIL = '$filiere'";
            $Etablissement = mysqli_query($conn, $r_etab);
            $row = mysqli_fetch_assoc($Etablissement);

            $fil = $row["CODEETAB"];

            // Comptage des étudiants visibles
            $stud = "SELECT * FROM etudiant";
            $students = mysqli_query($conn, $stud);
            $nb_etud = mysqli_num_rows($students);

            // Génération du matricule
            $part1 = strlen($nom) >= 3 ? substr($nom, 0, 3) : str_pad($nom, 3, "X");
            $part2=strlen($prenom) >= 3 ? substr($prenom, 0, 3) : str_pad($prenom, 3, "X");
            $part2 =  mb_strtoupper($part2, 'UTF-8');
            
            if($nb_etud < 10){
                $part3 = "00".$nb_etud;
            }
            elseif($nb_etud < 100){
                $part3 = "0".$nb_etud;
            }else{
                $part3 = $nb_etud."";
            }
            $matricule = $part1 . $part2 . $part3;

            // Insertion dans la base de données
            $sql = "INSERT INTO etudiant (MATRICULE, NOMS, PRENOM, DATE_N, LIEUN, SEXE, EMAIL, ETELEPHONE, CODEFIL, CODENIVEAU)
                    VALUES ('$matricule', '$nom', '$prenom', '$date_naissance', '$lieu', '$sexe', '$mail', '$telephone', '$filiere', '$niveau')";

            $mdp = password_hash($matricule, PASSWORD_DEFAULT);
            $sql_u = "INSERT INTO users (idusers, pass) VALUES ('$matricule', '$mdp')";

            if (mysqli_query($conn, $sql) && mysqli_query($conn, $sql_u)) {

                $message = "Bonjour $nom,\nBienvenue à UCAC. Le lien du site est ...\nVos ID sont :\n- Nom d'utilisateur : $matricule\n- Mot de passe : $matricule";
                // $headers = "From: ucac/icy\r\nReply-To: dhamaal_xxxx@yahoo.in\r\n";

                // mail($to, $subject, $message, $headers);
                $email = new PHPMailer(true);
                EnvoieMail($email,$mail,$message);
                echo "<script>alert('Ajouté avec succès !');</script>";
                header("Location: admin.php");

            } else {
                echo "<script>alert('Erreur lors de l'ajout.');</script>";
                header("Location: admin.php");
            }

            mysqli_close($conn);
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href = "style.css">
    <title>Ajouter un(e) nouvel(le) enseignant(e)</title>
</head>
<body>
    
<div class="form-container">
    <legend>Ajouter un(e) nouvel(le) enseignant(e)</legend>
    <form action="#" method="POST" class="allform">
        <label>Nom :</label>
        <input type="text" name="NOMS" required>

        <label>Prenoms :</label>
        <input type="text" name="PRENOM" required>

        <label>Date de naissance :</label>
        <input type="date" name="DATE_N" required>
		
		<label>Lieu de naissance :</label>
        <input type="text" name="LIEUN" required>

        <label>Sexe :</label>
        <select name="SEXE" id="sex">
            <option value="Homme">Homme</option>
            <option value="Femme">Femme</option>
        </select><br>

        <label>Addresse mail :</label>
        <input type="email" name="EMAIL" required>

        <label>Telephone :</label>
        <input type="text" name="ETELEPHONE" required>
		
        <div id="classeform">
            <div>
                <label>Filiere :</label>
                <select name="CODEFIL">
                <?php
                    if(mysqli_num_rows($filiere)>0){
                        While($row=mysqli_fetch_assoc($filiere)){
                            echo "<option value='".$row["CODEFIL"]."'>".$row["CODEFIL"]."</option>";
                        }
                    }
                    else{
                        echo "Pas de filiere pour l'instant.";
                        header("Location: admin.php");
                    }
                ?>
                </select><!-- <br> -->
            </div>

            <div>
                <label>Niveau :</label>
                <select name="CODENIVEAU">
                <?php
                    if(mysqli_num_rows($niveau)>0){
                        While($row=mysqli_fetch_assoc($niveau)){
                            echo "<option value='".$row["CODENIVEAU"]."'>".$row["CODENIVEAU"]."</option>";
                        }
                    }
                ?>
                </select><br>
            </div>
            
        </div>
		
        <input type="submit" name="submit" value="Ajouter">
        
    </form>

        </div>
        <script src="script.js"></script>
</body>
</html>
