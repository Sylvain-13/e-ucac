<?php
    include("db.php");
    session_start();

    if (isset($_POST['submit'])) {
        $nom = mysqli_real_escape_string($conn, $_POST["NOMENS"]);
        $nom = mb_strtoupper($nom, 'UTF-8');
    
        $prenom = mysqli_real_escape_string($conn, $_POST["PRENOMENS"]);
        $prenom = mb_convert_case($prenom, MB_CASE_TITLE, 'UTF-8');
    
        $date_naissance = mysqli_real_escape_string($conn, $_POST["DATENE"]);
        $sexe = mysqli_real_escape_string($conn, $_POST["SEXE"]);
        $mail = mysqli_real_escape_string($conn, $_POST["MAILENS"]);
        $telephone = mysqli_real_escape_string($conn, $_POST["TEL_ENS"]);
        
        // Vérification de l'existence de l'email
        $select = "SELECT * FROM enseignant WHERE MAILENS = '$mail'";
        $result = mysqli_query($conn, $select);
    
        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('L'utilisateur existe déjà !');</script>";
        } else {
    
            // Comptage des étudiants visibles
            $stud = "SELECT * FROM enseignant";
            $students = mysqli_query($conn, $stud);
            $nb_etud = mysqli_num_rows($students);
            $nombre_detudiants = strval($nb_etud);

            // Génération du matricule
            $part1 = strlen($nom) >= 3 ? substr($nom, 0, 3) : str_pad($nom, 3, "X");
            $part2 =  mb_strtoupper(strlen($prenom) >= 3 ? substr($prenom, 0, 3) : str_pad($prenom, 3, "X"), 'UTF-8');
            $part3 = str_pad($nombre_detudiants,3,"0",STR_PAD_LEFT);
            // if($nb_etud <10 ){
            //     $part3 = "00".$nb_etud;
            // }
            // elseif($nb_etud < 100){
            //     $part3 = "0".$nb_etud;
            // }else{
            //     $part3 = $nb_etud."";
            // }
            $matricule = $part1 . $part2 . $part3;
    
            // Insertion dans la base de données
            $sql = "INSERT INTO enseignant (IDENSEINGNANT, NOMENS, PRENOMENS, DATENE, SEXE, MAILENS, TEL_ENS)
                    VALUES ('$matricule', '$nom', '$prenom', '$date_naissance', '$sexe', '$mail', '$telephone')";
    
            $mdp = password_hash($matricule, PASSWORD_DEFAULT);
            $sql_u = "INSERT INTO users (idusers, pass,statut) 
                    VALUES ('$matricule', '$mdp','enseignant')";
    
            if (mysqli_query($conn, $sql) && mysqli_query($conn, $sql_u)) {
                $to = $mail;
                $subject = "Accès à la plateforme de l'université catholique";
                $message = "Bonjour $nom,\nBienvenue à UCAC. Le lien du site est ...\nVos ID sont :\n- Nom d'utilisateur : $matricule\n- Mot de passe : $matricule";
                $headers = "From: ucac/icy\r\nReply-To: dhamaal_xxxx@yahoo.in\r\n";
    
                mail($to, $subject, $message, $headers);
                echo "<script>alert('Ajouté avec succès !');</script>";
                header("Location: indexEns.php");
    
            } else {
                echo "<script>alert('Erreur lors de l'ajout.');</script>";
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
    <title>Ajouter un(e) nouvel(le) etudiant(e)</title>
</head>
<body>
    
<div class="form-container">
    <legend>Ajouter un(e) nouvel(le) etudiant(e)</legend>
    <form action="" method="POST" class="allform">
        <label>Nom :</label>
        <input type="text" name="NOMENS" required>

        <label>Prenoms :</label>
        <input type="text" name="PRENOMENS" required>

        <label>Date de naissance :</label>
        <input type="date" name="DATENE" required>

        <label>Sexe :</label>
        <select name="SEXE" id="sex">
            <option value="Homme">Homme</option>
            <option value="Femme">Femme</option>
        </select><br>

        <label>Addresse mail :</label>
        <input type="email" name="MAILENS" required>

        <label>Telephone :</label>
        <input type="text" name="TEL_ENS" required>
            
        <input type="submit" name="submit" value="Ajouter">
        
    </form>

</div>

<script src="script.js"></script>
</body>
</html>
