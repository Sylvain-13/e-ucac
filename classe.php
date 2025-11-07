<?php
session_start();
    include("db.php");

    if(isset($_GET['CODEFIL']) && isset($_GET['CODENIVEAU'])){
        $filiere=$_GET['CODEFIL'];
        $niveau=$_GET['CODENIVEAU'];

        $stud = "SELECT * FROM etudiant where access='visible' AND CODEFIL='$filiere' AND CODENIVEAU='$niveau'";
        $students = mysqli_query($conn , $stud);
    }
    // filiere=isset($_GET['CODEFIL'])?$_GET['CODEFIL']:'inconnu';
    // $niveau=isset($_GET['CODENIVEAU'])?$_GET['CODENIVEAU']:'inconnu';
    
    // $stud = "SELECT * FROM etudiant where access='visible' AND CODEFIL='$filiere' AND CODENIVEAU='$niveau'";
    // $students = mysqli_query($conn , $stud);    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLASSE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="index">
    <fieldset><!--Liste des Etudiants-->
    <legend>Liste des Etudiants</legend>
            
            <form METHOD="POST" action="" class="rechercheAd">
                <input placeholder="Rechercher un Etudiant par son code" name="">
                <button type="submit">Rechercher</button>
            </form>

            <table border="1" class="listes">

                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Matricule</th>
                        <th>Noms</th>
                        <th>Prenoms</th>
                        <th>Date de naissance</th>
                        <th>Lieu de naissance</th>
                        <th>Sexe</th>
                        <th>Email</th>
                        <th>Telephone</th>
                        <th>Filiere</th>
                        <th>NIVEAU</th>
                        <th>OPTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if(mysqli_num_rows($students)>0){
                        While($row=mysqli_fetch_assoc($students)){
                            echo "<tr>";
                            // echo "<td><img src='".$row["E_IMAGE"]."' alt=''></td>";
                            echo "<td><img src='img/user.jpg' alt='' width=30px height=auto></td>";
                            echo "<td>".$row["MATRICULE"]."</td>";
                            echo "<td>".$row["NOMS"]."</td>";
                            echo "<td>".$row["PRENOM"]."</td>";
                            echo "<td>".$row["DATE_N"]."</td>";
                            echo "<td>".$row["LIEUN"]."</td>";
                            echo "<td>".$row["SEXE"]."</td>";
                            echo "<td>".$row["EMAIL"]."</td>";
                            echo "<td>".$row["ETELEPHONE"]."</td>";
                            echo "<td>".$row["CODEFIL"]."</td>";
                            echo "<td>".$row["CODENIVEAU"]."</td>";

                            echo"<td>
                                <a href='modifier.php?MATRICULE=". $row["MATRICULE"]."'><button class='modifier_b'></button></a>
                                <a href='supp.php?MATRICULE=". $row["MATRICULE"]."'><button class='suppr_b'></button></a>
                                <a href='etudiant.php?MATRICULE=". $row["MATRICULE"]."'><button class='details_b'>...</button></a>
                            </td>";
                            echo "</tr>";
                        }
                    }
                    else{
                        echo "<tr><td colspan ='8'>Pas d'etablissements</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
    </fieldset>

    <script src="script.js"></script>
</body>
</html>